<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','property_id','resident_id','unit_id',
        'document_type','title','file_path','original_name',
        'mime_type','size_bytes','description','uploaded_by',
    ];

    const TYPES = ['lease'=>'Lease Agreement','id'=>'ID Document','ownership'=>'Ownership Document','inspection'=>'Inspection Report','other'=>'Other'];

    public function property(): BelongsTo { return $this->belongsTo(EstateProperty::class, 'property_id'); }
    public function resident(): BelongsTo { return $this->belongsTo(Resident::class); }
    public function unit(): BelongsTo { return $this->belongsTo(PropertyUnit::class, 'unit_id'); }

    public function fileSizeFormatted(): string
    {
        $bytes = $this->size_bytes ?? 0;
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
        return $bytes . ' B';
    }
}
