<?php
namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\EstateProperty;
use App\Models\PropertyUnit;
use App\Models\Resident;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Document::query()->with(['property', 'resident'])->orderByDesc('created_at');
        if ($type = $request->query('type')) $query->where('document_type', $type);
        if ($search = $request->query('search')) $query->where('title', 'like', "%$search%");

        return view('documents.index', ['documents' => $query->get(), 'navStats' => $this->navigationStats()]);
    }

    public function create(): View
    {
        return view('documents.create', [
            'properties' => EstateProperty::orderBy('name')->get(),
            'units' => PropertyUnit::with('property')->orderBy('unit_number')->get(),
            'residents' => Resident::orderBy('name')->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'unit_id' => ['nullable', 'integer'],
            'resident_id' => ['nullable', 'integer'],
            'document_type' => ['required', 'string'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $file = $request->file('file');
        $path = $file->store('documents/' . $business->id, 'local');

        Document::create([
            'business_id' => $business->id,
            'property_id' => $data['property_id'] ?? null,
            'unit_id' => $data['unit_id'] ?? null,
            'resident_id' => $data['resident_id'] ?? null,
            'document_type' => $data['document_type'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        return redirect()->route('documents.index')->with('status', 'Document uploaded.');
    }

    public function show(Document $document): View
    {
        $document->load(['property', 'unit', 'resident']);
        return view('documents.show', ['document' => $document, 'navStats' => $this->navigationStats()]);
    }

    public function download(Document $document)
    {
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);
        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(Document $document): RedirectResponse
    {
        Storage::disk('local')->delete($document->file_path);
        $document->delete();
        return redirect()->route('documents.index')->with('status', 'Document deleted.');
    }
}
