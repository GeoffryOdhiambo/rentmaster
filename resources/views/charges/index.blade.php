<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Service charges</title>
        <style>
            body { font-family:'Segoe UI',sans-serif; margin:2rem; background:#f5f5f4; color:#111; }
            h1 { margin-bottom:0.5rem; }
            table { width:100%; border-collapse:collapse; margin-top:1rem; background:#fff; }
            th,td { padding:0.6rem; border-bottom:1px solid #e5e7eb; text-align:left; }
            thead { background:#f8fafc; text-transform:uppercase; font-size:0.8rem; }
            button { padding:0.5rem 1rem; border:none; background:#111827; color:#fff; border-radius:6px; cursor:pointer; }
            .muted { color:#6b7280; }
            .modal { position:fixed; inset:0; background:rgba(15,15,20,0.55); display:none; align-items:center; justify-content:center; padding:1rem; }
            .modal.open { display:flex; }
            .panel { background:#fff; border-radius:12px; padding:1.5rem; width:min(400px,100%); }
            label { display:flex; flex-direction:column; gap:0.3rem; margin-bottom:1rem; font-size:0.95rem; }
            input, textarea { border:1px solid #d1d5db; border-radius:8px; padding:0.5rem; font-size:1rem; }
            textarea { min-height:60px; resize:vertical; }
            .error { color:#b91c1c; font-size:0.85rem; }
        </style>
    </head>
    <body>
        <a href="{{ route('residents.index') }}" style="text-decoration:none;color:#2563eb;">← Back</a>
        <h1>Service charges</h1>
        <p class="muted">Click the button below to open the editor. No fancy template—just the numbers you need.</p>
        <button id="open-modal">Edit charges</button>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Amount</th>
                    <th>Frequency</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($definitions as $code => $definition)
                    @php $charge = $charges->get($code); @endphp
                    <tr>
                        <td>{{ $charge->name ?? $definition['label'] }}</td>
                        <td>KES {{ number_format((float) ($charge->amount ?? 0), 2) }}</td>
                        <td>{{ $charge->frequency ?? $definition['default_frequency'] }}</td>
                        <td>{{ $charge->description ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="modal" id="modal">
            <div class="panel">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                    <strong>Update charges</strong>
                    <button type="button" id="close-modal" style="background:#e5e7eb;color:#111;padding:0.25rem 0.6rem;">×</button>
                </div>

                @if (session('status'))
                    <p style="padding:0.5rem;background:#ecfdf5;color:#065f46;border-radius:8px;">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('charges.update') }}">
                    @csrf
                    @foreach ($definitions as $code => $definition)
                        @php $charge = $charges->get($code); @endphp
                        <label>
                            <span>{{ $definition['label'] }} amount (KES)</span>
                            <input type="number" step="0.01" min="0" name="charges[{{ $code }}][amount]" value="{{ old("charges.$code.amount", $charge->amount ?? 0) }}">
                            @error("charges.$code.amount") <span class="error">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span>Frequency</span>
                            <input type="text" name="charges[{{ $code }}][frequency]" value="{{ old("charges.$code.frequency", $charge->frequency ?? $definition['default_frequency']) }}">
                            @error("charges.$code.frequency") <span class="error">{{ $message }}</span> @enderror
                        </label>
                        <label>
                            <span>Description</span>
                            <textarea name="charges[{{ $code }}][description]">{{ old("charges.$code.description", $charge->description ?? '') }}</textarea>
                            @error("charges.$code.description") <span class="error">{{ $message }}</span> @enderror
                        </label>
                        <hr>
                    @endforeach
                    <div style="text-align:right;">
                        <button type="submit">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            const modal = document.getElementById('modal');
            const openBtn = document.getElementById('open-modal');
            const closeBtn = document.getElementById('close-modal');
            const open = () => modal.classList.add('open');
            const close = () => modal.classList.remove('open');
            openBtn.addEventListener('click', open);
            closeBtn.addEventListener('click', close);
            modal.addEventListener('click', e => { if (e.target === modal) close(); });
            @if ($errors->any() || session('status'))
                open();
            @endif
        </script>
    </body>
</html>
