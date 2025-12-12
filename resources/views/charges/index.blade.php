<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Service charges</title>
        <style>
            :root { color-scheme: light; }
            * { box-sizing: border-box; font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif; }
            body { margin:0; background:#f4f6fb; color:#0f172a; min-height:100vh; }
            .shell { max-width:1100px; margin:0 auto; padding:2rem 1.5rem 4rem; }
            .crumbs { text-transform:uppercase; font-size:0.75rem; letter-spacing:0.08em; color:#94a3b8; }
            h1 { font-size:2.5rem; margin:0.3rem 0; }
            p.lede { color:#64748b; margin-bottom:2rem; }
            .card { background:#fff; border-radius:20px; padding:1.75rem; box-shadow:0 20px 45px rgba(15,23,42,0.08); border:1px solid #e5e9f3; }
            table { width:100%; border-collapse:collapse; margin-top:1rem; }
            th,td { padding:0.75rem 0.5rem; border-bottom:1px solid #eef1f6; text-align:left; }
            thead { background:#f8fafc; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.05em; color:#94a3b8; }
            .actions { display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center; }
            .chip-btn { border:none; border-radius:999px; padding:0.65rem 1.3rem; cursor:pointer; font-weight:600; }
            .chip-btn.primary { background:#0f172a; color:#fff; }
            .chip-btn.secondary { background:#e2e8f0; color:#111; }
            .muted { color:#94a3b8; }
            .modal { position:fixed; inset:0; background:rgba(15,23,42,0.55); display:none; align-items:center; justify-content:center; padding:1rem; z-index:50; }
            .modal.open { display:flex; }
            .panel { background:#fff; border-radius:18px; padding:1.5rem; width:min(420px,100%); box-shadow:0 25px 60px rgba(15,23,42,0.25); }
            label { display:flex; flex-direction:column; gap:0.35rem; margin-bottom:1rem; font-size:0.95rem; }
            input, textarea { border:1px solid #cbd5f5; border-radius:10px; padding:0.55rem 0.75rem; font-size:1rem; }
            textarea { min-height:70px; resize:vertical; }
            .error { color:#b91c1c; font-size:0.85rem; }
            hr { border:none; border-top:1px solid #e5e7eb; margin:1rem 0; }
            @media (max-width:768px){ .card { padding:1.25rem; } }
        </style>
    </head>
    <body>
        <div class="shell">
            <div class="crumbs">Service charges</div>
            <h1>Set your estate fees</h1>
            <p class="lede">These values appear on sign-up, invoices, and reminders. Keep them in sync with the Migaa noticeboard.</p>
            <div class="actions" style="margin-bottom:1rem;">
                <button class="chip-btn primary" id="openModal">Edit charges</button>
                <a class="chip-btn secondary" href="{{ route('residents.index') }}">← Back to residents</a>
            </div>

            <div class="card">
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
                                <td class="muted">{{ $charge->description ?? 'No notes yet.' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal" id="modal">
            <div class="panel">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                    <strong>Update charges</strong>
                    <button type="button" id="closeModal" style="border:none;background:#e2e8f0;border-radius:999px;padding:0.2rem 0.7rem;">×</button>
                </div>

                @if (session('status'))
                    <p style="padding:0.6rem;border-radius:10px;background:#ecfdf5;color:#065f46;">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('charges.update') }}">
                    @csrf
                    @foreach ($definitions as $code => $definition)
                        @php $charge = $charges->get($code); @endphp
                        <label>
                            <span>{{ $definition['label'] }} amount (KES)</span>
                            <input type="number" min="0" step="0.01" name="charges[{{ $code }}][amount]" value="{{ old("charges.$code.amount", $charge->amount ?? 0) }}">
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
                        <button class="chip-btn primary" type="submit">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            const modal = document.getElementById('modal');
            const openBtn = document.getElementById('openModal');
            const closeBtn = document.getElementById('closeModal');
            const openModal = () => modal.classList.add('open');
            const closeModal = () => modal.classList.remove('open');
            openBtn.addEventListener('click', openModal);
            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            @if ($errors->any() || session('status'))
                openModal();
            @endif
        </script>
    </body>
</html>
