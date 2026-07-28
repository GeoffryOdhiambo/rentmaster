@extends('layouts.app')
@section('title', 'Analytics - RentalMaster')
@section('page-breadcrumb', 'Insights / Analytics')
@section('page-title', 'Analytics')
@section('page-subtitle', 'Visual overview of collections, occupancy, and resident data.')

@section('content')

{{-- KPI CARDS --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:1.75rem;">
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem 1.5rem;border-top:3px solid #0ea5e9;box-shadow:0 1px 3px rgba(15,23,42,0.06);">
        <div style="font-size:0.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.4rem;">Total Collected</div>
        <div style="font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:700;color:#0f172a;line-height:1;">KES {{ number_format($kpi['collected'],0) }}</div>
        <div style="font-size:0.75rem;color:#94a3b8;margin-top:0.3rem;">All time payments</div>
    </div>
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem 1.5rem;border-top:3px solid #ef4444;box-shadow:0 1px 3px rgba(15,23,42,0.06);">
        <div style="font-size:0.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.4rem;">Outstanding</div>
        <div style="font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:700;color:#ef4444;line-height:1;">KES {{ number_format($kpi['outstanding'],0) }}</div>
        <div style="font-size:0.75rem;color:#94a3b8;margin-top:0.3rem;">Unpaid balances</div>
    </div>
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem 1.5rem;border-top:3px solid #10b981;box-shadow:0 1px 3px rgba(15,23,42,0.06);">
        <div style="font-size:0.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.4rem;">Occupancy Rate</div>
        <div style="font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:700;color:#10b981;line-height:1;">{{ $kpi['occupancyRate'] }}%</div>
        <div style="font-size:0.75rem;color:#94a3b8;margin-top:0.3rem;">{{ $occupancy['occupied'] }} of {{ $kpi['units'] }} units</div>
    </div>
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem 1.5rem;border-top:3px solid #8b5cf6;box-shadow:0 1px 3px rgba(15,23,42,0.06);">
        <div style="font-size:0.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.4rem;">Residents</div>
        <div style="font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:700;color:#0f172a;line-height:1;">{{ $kpi['residents'] }}</div>
        <div style="font-size:0.75rem;color:#94a3b8;margin-top:0.3rem;">Registered</div>
    </div>
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem 1.5rem;border-top:3px solid #f59e0b;box-shadow:0 1px 3px rgba(15,23,42,0.06);">
        <div style="font-size:0.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.4rem;">Vacant Units</div>
        <div style="font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:700;color:#f59e0b;line-height:1;">{{ $occupancy['vacant'] }}</div>
        <div style="font-size:0.75rem;color:#94a3b8;margin-top:0.3rem;">Available to assign</div>
    </div>
</div>

{{-- ROW 1: Revenue trend + Occupancy donut --}}
<div style="display:grid;grid-template-columns:1fr 320px;gap:1.25rem;margin-bottom:1.25rem;">

    {{-- Revenue trend --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.5rem;box-shadow:0 1px 3px rgba(15,23,42,0.06);">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1.25rem;">
            <div>
                <div style="font-size:0.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">12-Month Trend</div>
                <h2 style="margin:0.2rem 0 0;font-size:1rem;">Billed vs Collected</h2>
            </div>
            <div style="display:flex;align-items:center;gap:1rem;font-size:0.78rem;color:#64748b;">
                <span style="display:flex;align-items:center;gap:0.35rem;"><span style="display:inline-block;width:12px;height:3px;background:#0ea5e9;border-radius:2px;"></span>Collected</span>
                <span style="display:flex;align-items:center;gap:0.35rem;"><span style="display:inline-block;width:12px;height:3px;background:#e2e8f0;border-radius:2px;border:1.5px dashed #94a3b8;"></span>Billed</span>
            </div>
        </div>
        <canvas id="revenueChart" height="90"></canvas>
    </div>

    {{-- Occupancy donut --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.5rem;box-shadow:0 1px 3px rgba(15,23,42,0.06);">
        <div style="font-size:0.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">Unit Status</div>
        <h2 style="margin:0.2rem 0 1rem;font-size:1rem;">Occupancy Breakdown</h2>
        <div style="position:relative;max-width:200px;margin:0 auto;">
            <canvas id="occupancyChart"></canvas>
            <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;pointer-events:none;">
                <div style="font-family:'Sora',sans-serif;font-size:1.5rem;font-weight:700;color:#0f172a;">{{ $kpi['occupancyRate'] }}%</div>
                <div style="font-size:0.72rem;color:#94a3b8;font-weight:500;">occupied</div>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.5rem;margin-top:1.25rem;">
            @foreach([['Occupied','#0ea5e9',$occupancy['occupied']],['Vacant','#10b981',$occupancy['vacant']],['Reserved','#f59e0b',$occupancy['reserved']],['Maintenance','#ef4444',$occupancy['maintenance']]] as [$label,$color,$count])
            <div style="display:flex;align-items:center;gap:0.5rem;">
                <div style="width:10px;height:10px;border-radius:3px;background:{{ $color }};flex-shrink:0;"></div>
                <div>
                    <div style="font-size:0.75rem;color:#64748b;">{{ $label }}</div>
                    <div style="font-size:0.82rem;font-weight:700;color:#0f172a;">{{ $count }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ROW 2: Monthly collections bar + Residents by category --}}
<div style="display:grid;grid-template-columns:1fr 300px;gap:1.25rem;margin-bottom:1.25rem;">

    {{-- Monthly collections bar --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.5rem;box-shadow:0 1px 3px rgba(15,23,42,0.06);">
        <div style="font-size:0.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">Collections</div>
        <h2 style="margin:0.2rem 0 1.25rem;font-size:1rem;">Monthly Payments Received</h2>
        <canvas id="collectionsChart" height="100"></canvas>
    </div>

    {{-- Residents by category --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.5rem;box-shadow:0 1px 3px rgba(15,23,42,0.06);">
        <div style="font-size:0.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">People</div>
        <h2 style="margin:0.2rem 0 1rem;font-size:1rem;">Residents by Category</h2>
        <canvas id="categoryChart" style="max-height:200px;"></canvas>
        <div style="margin-top:1rem;display:flex;flex-direction:column;gap:0.4rem;">
            @foreach($residentsByCategory as $i => $cat)
            @php $colors = ['#0ea5e9','#10b981','#f59e0b','#8b5cf6','#ef4444','#06b6d4','#f97316','#84cc16']; @endphp
            <div style="display:flex;align-items:center;justify-content:space-between;font-size:0.8rem;">
                <div style="display:flex;align-items:center;gap:0.5rem;">
                    <div style="width:10px;height:10px;border-radius:3px;background:{{ $colors[$i % count($colors)] }};flex-shrink:0;"></div>
                    <span style="color:#475569;">{{ $cat['label'] }}</span>
                </div>
                <span style="font-weight:700;color:#0f172a;">{{ $cat['count'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ROW 3: Units per property --}}
@if($unitsPerProperty->isNotEmpty())
<div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.5rem;box-shadow:0 1px 3px rgba(15,23,42,0.06);">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1.25rem;">
        <div>
            <div style="font-size:0.7rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">Properties</div>
            <h2 style="margin:0.2rem 0 0;font-size:1rem;">Occupancy per Property</h2>
        </div>
        <div style="display:flex;align-items:center;gap:1rem;font-size:0.78rem;color:#64748b;">
            <span style="display:flex;align-items:center;gap:0.35rem;"><span style="display:inline-block;width:12px;height:10px;background:#0ea5e9;border-radius:2px;"></span>Occupied</span>
            <span style="display:flex;align-items:center;gap:0.35rem;"><span style="display:inline-block;width:12px;height:10px;background:#e2e8f0;border-radius:2px;"></span>Vacant</span>
        </div>
    </div>
    <canvas id="propertyChart" height="60"></canvas>
</div>
@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const months      = @json($monthLabels);
const collected   = @json($paymentsData);
const billed      = @json($billedData);
const outstanding = @json($outstandingData);
const occupancy   = @json($occupancy);
const categories  = @json($residentsByCategory);
const properties  = @json($propertiesChartData);

Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
Chart.defaults.font.size   = 12;
Chart.defaults.color       = '#94a3b8';

// 1. Revenue trend line chart
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [
            {
                label: 'Collected',
                data: collected,
                borderColor: '#0ea5e9',
                backgroundColor: 'rgba(14,165,233,0.08)',
                borderWidth: 2.5,
                pointRadius: 3,
                pointBackgroundColor: '#0ea5e9',
                tension: 0.4,
                fill: true,
            },
            {
                label: 'Billed',
                data: billed,
                borderColor: '#cbd5e1',
                borderDash: [5, 4],
                borderWidth: 2,
                pointRadius: 2,
                pointBackgroundColor: '#cbd5e1',
                tension: 0.4,
                fill: false,
            },
        ],
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0f172a',
                padding: 10,
                callbacks: {
                    label: ctx => ` KES ${Number(ctx.raw).toLocaleString()}`,
                },
            },
        },
        scales: {
            x: { grid: { display: false }, border: { display: false } },
            y: {
                grid: { color: '#f1f5f9' },
                border: { display: false },
                ticks: { callback: v => 'KES ' + Number(v).toLocaleString() },
            },
        },
    },
});

// 2. Occupancy donut
new Chart(document.getElementById('occupancyChart'), {
    type: 'doughnut',
    data: {
        labels: ['Occupied', 'Vacant', 'Reserved', 'Maintenance'],
        datasets: [{
            data: [occupancy.occupied, occupancy.vacant, occupancy.reserved, occupancy.maintenance],
            backgroundColor: ['#0ea5e9', '#10b981', '#f59e0b', '#ef4444'],
            borderWidth: 0,
            hoverOffset: 4,
        }],
    },
    options: {
        cutout: '72%',
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0f172a',
                padding: 10,
                callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw} units` },
            },
        },
    },
});

// 3. Monthly collections bar
new Chart(document.getElementById('collectionsChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Collected',
            data: collected,
            backgroundColor: months.map((_, i) => i === months.length - 1 ? '#0ea5e9' : 'rgba(14,165,233,0.25)'),
            borderRadius: 4,
            borderSkipped: false,
        }],
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0f172a',
                padding: 10,
                callbacks: { label: ctx => ` KES ${Number(ctx.raw).toLocaleString()}` },
            },
        },
        scales: {
            x: { grid: { display: false }, border: { display: false } },
            y: {
                grid: { color: '#f1f5f9' },
                border: { display: false },
                ticks: { callback: v => 'KES ' + Number(v).toLocaleString() },
            },
        },
    },
});

// 4. Residents by category donut
const catColors = ['#0ea5e9','#10b981','#f59e0b','#8b5cf6','#ef4444','#06b6d4','#f97316','#84cc16'];
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: categories.map(c => c.label),
        datasets: [{
            data: categories.map(c => c.count),
            backgroundColor: catColors.slice(0, categories.length),
            borderWidth: 0,
            hoverOffset: 4,
        }],
    },
    options: {
        cutout: '65%',
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0f172a',
                padding: 10,
                callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw}` },
            },
        },
    },
});

// 5. Units per property horizontal bar
if (properties.length && document.getElementById('propertyChart')) {
    new Chart(document.getElementById('propertyChart'), {
        type: 'bar',
        data: {
            labels: properties.map(p => p.name),
            datasets: [
                {
                    label: 'Occupied',
                    data: properties.map(p => p.occupied),
                    backgroundColor: '#0ea5e9',
                    borderRadius: 4,
                    borderSkipped: false,
                },
                {
                    label: 'Vacant',
                    data: properties.map(p => p.vacant),
                    backgroundColor: '#e2e8f0',
                    borderRadius: 4,
                    borderSkipped: false,
                },
            ],
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    padding: 10,
                },
            },
            scales: {
                x: {
                    stacked: true,
                    grid: { color: '#f1f5f9' },
                    border: { display: false },
                    ticks: { stepSize: 1 },
                },
                y: {
                    stacked: true,
                    grid: { display: false },
                    border: { display: false },
                },
            },
        },
    });
}
</script>
@endpush
