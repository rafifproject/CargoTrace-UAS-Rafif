@extends('layouts.operator')

@section('title', 'Dasbor Operasional')

@section('content')
{{-- Page Header --}}
<div class="mb-3 flex flex-wrap items-center justify-between gap-2">
    <div>
        <h1 class="text-base sm:text-lg font-bold text-slate-800 dark:text-white tracking-tight">Dasbor Operasional</h1>
        <p class="text-[11px] text-slate-500 dark:text-slate-400">Kelola dan pantau seluruh operasional pengiriman kargo.</p>
    </div>
    <a href="{{ route('operator.shipments.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-semibold transition-colors shadow-xs">
        <i data-lucide="package-plus" class="w-3.5 h-3.5"></i>
        Buat Pengiriman
    </a>
</div>

{{-- KPI Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 mb-3">
    <div class="bg-white dark:bg-[#0A1128] rounded-xl p-3 border border-slate-200 dark:border-slate-800 shadow-xs flex items-center justify-between">
        <div>
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Total Aktif</span>
            <div class="text-xl font-extrabold text-slate-800 dark:text-white mt-0.5 leading-tight">{{ $activeShipments }}</div>
            <p class="text-[10px] text-slate-400">Pengiriman Aktif</p>
        </div>
        <div class="w-8 h-8 rounded-lg bg-cyan-500/10 flex items-center justify-center shrink-0">
            <i data-lucide="package" class="w-4 h-4 text-cyan-500"></i>
        </div>
    </div>

    <div class="bg-white dark:bg-[#0A1128] rounded-xl p-3 border border-slate-200 dark:border-slate-800 shadow-xs flex items-center justify-between">
        <div>
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Dalam Proses</span>
            <div class="text-xl font-extrabold text-blue-500 mt-0.5 leading-tight">{{ $inTransit }}</div>
            <p class="text-[10px] text-slate-400">Dalam Perjalanan</p>
        </div>
        <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center shrink-0">
            <i data-lucide="truck" class="w-4 h-4 text-blue-500"></i>
        </div>
    </div>

    <div class="bg-white dark:bg-[#0A1128] rounded-xl p-3 border border-slate-200 dark:border-slate-800 shadow-xs flex items-center justify-between">
        <div>
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Terkirim</span>
            <div class="text-xl font-extrabold text-emerald-500 mt-0.5 leading-tight">{{ $delivered }}</div>
            <p class="text-[10px] text-slate-400">Sudah Diterima</p>
        </div>
        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center shrink-0">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500"></i>
        </div>
    </div>

    <div class="bg-white dark:bg-[#0A1128] rounded-xl p-3 border border-slate-200 dark:border-slate-800 shadow-xs flex items-center justify-between">
        <div>
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Terlambat</span>
            <div class="text-xl font-extrabold text-rose-500 mt-0.5 leading-tight">{{ $delayed }}</div>
            <p class="text-[10px] text-slate-400">Melewati ETA</p>
        </div>
        <div class="w-8 h-8 rounded-lg bg-rose-500/10 flex items-center justify-center shrink-0">
            <i data-lucide="clock-alert" class="w-4 h-4 text-rose-500"></i>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="grid grid-cols-1 lg:grid-cols-5 gap-3 mb-3">
    {{-- Status Donut Chart --}}
    <div class="lg:col-span-2 bg-white dark:bg-[#0A1128] rounded-xl p-3.5 border border-slate-200 dark:border-slate-800 shadow-xs">
        <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200 mb-2.5">Status Pengiriman</h3>
        <div class="flex items-center gap-4">
            <div class="relative w-24 h-24 flex-shrink-0">
                <canvas id="donutChart"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-lg font-bold text-slate-800 dark:text-white leading-none">{{ array_sum($statusCounts) }}</span>
                    <span class="text-[9px] text-slate-400 mt-0.5">Total</span>
                </div>
            </div>
            <div class="space-y-1.5 text-[11px] flex-1">
                @php
                    $statusLabels = ['IN_TRANSIT' => ['Dalam Perjalanan', 'bg-blue-500'], 'DELIVERED' => ['Terkirim', 'bg-emerald-500'], 'DELAYED' => ['Terlambat', 'bg-rose-500'], 'BOOKED' => ['Dipesan', 'bg-amber-500'], 'PICKED_UP' => ['Diambil', 'bg-purple-500']];
                @endphp
                @foreach($statusCounts as $key => $count)
                    @if(isset($statusLabels[$key]))
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full {{ $statusLabels[$key][1] }} flex-shrink-0"></span>
                                <span class="text-slate-500 dark:text-slate-400">{{ $statusLabels[$key][0] }}</span>
                            </div>
                            <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $count }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    {{-- 7-Day Trend Chart --}}
    <div class="lg:col-span-3 bg-white dark:bg-[#0A1128] rounded-xl p-3.5 border border-slate-200 dark:border-slate-800 shadow-xs flex flex-col justify-between">
        <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200 mb-2">Tren Pengiriman (7 Hari)</h3>
        <div class="h-28 relative">
            <canvas id="trendChart"></canvas>
        </div>
    </div>
</div>

{{-- Bottom Row: Worklist + Exceptions --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
    {{-- Quick Worklist --}}
    <div class="lg:col-span-2 bg-white dark:bg-[#0A1128] rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
        <div class="px-3.5 py-2.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200">Pengiriman Terbaru</h3>
            <a href="{{ route('operator.shipments.index') }}" class="text-[11px] text-cyan-500 hover:text-cyan-400 font-medium">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-slate-50 dark:bg-slate-900/50">
                    <tr>
                        <th class="text-left px-3.5 py-2 text-[11px] font-semibold text-slate-500 dark:text-slate-400">No. Resi</th>
                        <th class="text-left px-2.5 py-2 text-[11px] font-semibold text-slate-500 dark:text-slate-400">Ekspedisi</th>
                        <th class="text-left px-2.5 py-2 text-[11px] font-semibold text-slate-500 dark:text-slate-400">Status</th>
                        <th class="text-left px-2.5 py-2 text-[11px] font-semibold text-slate-500 dark:text-slate-400">ETA</th>
                        <th class="text-left px-2.5 py-2 text-[11px] font-semibold text-slate-500 dark:text-slate-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($recentShipments as $shipment)
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-900/40 transition-colors">
                        <td class="px-3.5 py-2">
                            <span class="font-mono font-semibold text-slate-700 dark:text-slate-200">{{ $shipment->shipment_number }}</span>
                            <p class="text-[11px] text-slate-400">{{ $shipment->customer?->name ?? '-' }}</p>
                        </td>
                        <td class="px-2.5 py-2 text-slate-600 dark:text-slate-300">{{ $shipment->carrier?->name ?? '-' }}</td>
                        <td class="px-2.5 py-2">
                            @php
                                $statusMap = ['CREATED' => ['Dibuat','slate'], 'BOOKED' => ['Dipesan','amber'], 'PICKED_UP' => ['Diambil','purple'], 'IN_TRANSIT' => ['Dalam Perjalanan','blue'], 'DELIVERED' => ['Terkirim','emerald']];
                                [$label, $color] = $statusMap[$shipment->status] ?? [$shipment->status, 'slate'];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-{{ $color }}-100 text-{{ $color }}-700 dark:bg-{{ $color }}-900/40 dark:text-{{ $color }}-300">{{ $label }}</span>
                        </td>
                        <td class="px-2.5 py-2 text-slate-500 dark:text-slate-400">
                            {{ $shipment->estimated_time_arrival ? \Carbon\Carbon::parse($shipment->estimated_time_arrival)->format('d M Y') : '-' }}
                        </td>
                        <td class="px-2.5 py-2">
                            <a href="{{ route('operator.shipments.show', $shipment) }}" class="text-cyan-500 hover:text-cyan-400 font-medium">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-3.5 py-6 text-center text-slate-400">Belum ada pengiriman aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Active Exceptions Panel --}}
    <div class="bg-white dark:bg-[#0A1128] rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
        <div class="px-3.5 py-2.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200">Pengecualian Aktif</h3>
            <a href="{{ route('operator.exceptions.index') }}" class="text-[11px] text-amber-500 hover:text-amber-400 font-medium">Kelola →</a>
        </div>
        <div class="p-3 space-y-2">
            @forelse($activeExceptions as $ex)
            <div class="p-2.5 rounded-lg border {{ $ex->severity === 'CRITICAL' ? 'bg-rose-50 border-rose-200 dark:bg-rose-950/30 dark:border-rose-800/50' : 'bg-amber-50 border-amber-200 dark:bg-amber-950/30 dark:border-amber-800/50' }}">
                <div class="flex items-start justify-between gap-2 mb-0.5">
                    <span class="text-[11px] font-semibold {{ $ex->severity === 'CRITICAL' ? 'text-rose-700 dark:text-rose-300' : 'text-amber-700 dark:text-amber-300' }}">{{ $ex->exception_type }}</span>
                    <span class="text-[9px] px-1.5 py-0.5 rounded font-bold {{ $ex->severity === 'CRITICAL' ? 'bg-rose-200 text-rose-800 dark:bg-rose-900 dark:text-rose-200' : 'bg-amber-200 text-amber-800 dark:bg-amber-900 dark:text-amber-200' }}">{{ $ex->severity }}</span>
                </div>
                <p class="text-[10px] text-slate-500 dark:text-slate-400 font-mono">{{ $ex->shipment?->shipment_number }}</p>
                <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-0.5 line-clamp-2">{{ $ex->description }}</p>
            </div>
            @empty
            <div class="py-5 text-center text-xs text-slate-400">
                <i data-lucide="shield-check" class="w-6 h-6 mx-auto mb-1.5 text-emerald-400 opacity-60"></i>
                <p>Tidak ada pengecualian aktif.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const isDark = document.documentElement.classList.contains('dark');
const gridColor = isDark ? 'rgba(100,116,139,0.15)' : 'rgba(100,116,139,0.1)';
const textColor = isDark ? '#94a3b8' : '#64748b';

// Donut Chart
const donutCtx = document.getElementById('donutChart').getContext('2d');
new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: ['Dalam Perjalanan', 'Terkirim', 'Terlambat', 'Dipesan', 'Diambil'],
        datasets: [{
            data: [{{ $statusCounts['IN_TRANSIT'] }}, {{ $statusCounts['DELIVERED'] }}, {{ $statusCounts['DELAYED'] }}, {{ $statusCounts['BOOKED'] }}, {{ $statusCounts['PICKED_UP'] }}],
            backgroundColor: ['#0F382B', '#3E6B48', '#B84A4A', '#C68B2C', '#9E3F22'],
            borderWidth: 0,
            hoverOffset: 4,
        }]
    },
    options: {
        cutout: '70%',
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: (ctx) => ` ${ctx.label}: ${ctx.raw}` } } },
    }
});

// Trend Line Chart
const trendCtx = document.getElementById('trendChart').getContext('2d');
new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($trendDates) !!},
        datasets: [{
            label: 'Volume Pengiriman',
            data: {!! json_encode($trendValues) !!},
            borderColor: '#9E3F22',
            backgroundColor: 'rgba(158,63,34,0.10)',
            borderWidth: 2,
            pointBackgroundColor: '#9E3F22',
            pointRadius: 3,
            tension: 0.4,
            fill: true,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: gridColor }, ticks: { color: textColor, font: { size: 10 } } },
            y: { grid: { color: gridColor }, ticks: { color: textColor, font: { size: 10 }, stepSize: 1 }, beginAtZero: true },
        }
    }
});
</script>
@endpush

