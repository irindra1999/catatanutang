@extends('layouts.app')

@section('title', 'Dashboard - SI Hutang')

@section('content')
<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <div class="card text-white h-100 bg-danger bg-gradient border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h6 class="card-title text-white-50 mb-1">Total Hutang Saya</h6>
                        <h3 class="card-text fw-bold mb-0">Rp {{ number_format($totalDebtMasuk, 0, ',', '.') }}</h3>
                        <small class="text-white-50">Sisa dari total Rp {{ number_format($originalTotalDebtMasuk, 0, ',', '.') }}</small>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="bi bi-arrow-down-left-circle fs-3"></i>
                    </div>
                </div>
                @if($originalTotalDebtMasuk > 0)
                    <div class="progress bg-white bg-opacity-25" style="height: 6px;">
                        @php
                            $percentMasuk = (($originalTotalDebtMasuk - $totalDebtMasuk) / $originalTotalDebtMasuk) * 100;
                        @endphp
                        <div class="progress-bar bg-white" role="progressbar" style="width: {{ $percentMasuk }}%" aria-valuenow="{{ $percentMasuk }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <small class="text-white-50" style="font-size: 0.7rem;">Terbayar: {{ number_format($percentMasuk, 1) }}%</small>
                        <small class="text-white-50" style="font-size: 0.7rem;">Sudah bayar: Rp {{ number_format($originalTotalDebtMasuk - $totalDebtMasuk, 0, ',', '.') }}</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card text-white h-100 bg-success bg-gradient border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h6 class="card-title text-white-50 mb-1">Total Piutang (Hutang Keluar)</h6>
                        <h3 class="card-text fw-bold mb-0">Rp {{ number_format($totalDebtKeluar, 0, ',', '.') }}</h3>
                        <small class="text-white-50">Sisa dari total Rp {{ number_format($originalTotalDebtKeluar, 0, ',', '.') }}</small>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="bi bi-arrow-up-right-circle fs-3"></i>
                    </div>
                </div>
                @if($originalTotalDebtKeluar > 0)
                    <div class="progress bg-white bg-opacity-25" style="height: 6px;">
                        @php
                            $percentKeluar = (($originalTotalDebtKeluar - $totalDebtKeluar) / $originalTotalDebtKeluar) * 100;
                        @endphp
                        <div class="progress-bar bg-white" role="progressbar" style="width: {{ $percentKeluar }}%" aria-valuenow="{{ $percentKeluar }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <small class="text-white-50" style="font-size: 0.7rem;">Diterima: {{ number_format($percentKeluar, 1) }}%</small>
                        <small class="text-white-50" style="font-size: 0.7rem;">Sudah terima: Rp {{ number_format($originalTotalDebtKeluar - $totalDebtKeluar, 0, ',', '.') }}</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row mb-4">
    <div class="col-12 col-lg-8 mb-4 mb-lg-0">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-primary"><i class="bi bi-graph-up me-2"></i>Tren Hutang & Piutang ({{ $currentMonthName }})</h6>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="debtTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-primary"><i class="bi bi-pie-chart me-2"></i>Status Pelunasan</h6>
            </div>
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                <div style="width: 100%; max-width: 250px; height: 250px; position: relative;">
                    <canvas id="statusChart"></canvas>
                </div>
                <div class="mt-4 w-100">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Belum Lunas</span>
                        <span class="small fw-bold">{{ $belumLunasCount }} Catatan</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="small text-muted">Lunas</span>
                        <span class="small fw-bold">{{ $lunasCount }} Catatan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Debts -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
                <h6 class="m-0 fw-bold text-primary"><i class="bi bi-clock-history me-2"></i>Catatan Terakhir</h6>
                <a href="{{ route('debts.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 px-4 py-3 text-muted small fw-bold">NAMA</th>
                                <th class="border-0 py-3 text-muted small fw-bold text-center">JENIS</th>
                                <th class="border-0 py-3 text-muted small fw-bold">JUMLAH</th>
                                <th class="border-0 py-3 text-muted small fw-bold">SISA</th>
                                <th class="border-0 px-4 py-3 text-muted small fw-bold text-end">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDebts as $debt)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="fw-bold">{{ $debt->name }}</div>
                                        <small class="text-muted">{{ $debt->date->format('d M Y') }}</small>
                                        @if($debt->tenor)
                                            <div class="small text-muted">Tenor: {{ $debt->remaining_tenor }}/{{ $debt->tenor }} bln</div>
                                        @endif
                                    </td>
                                    <td class="text-center py-3">
                                        <span class="badge {{ $debt->type == 'masuk' ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success' }} rounded-pill px-3">
                                            {{ $debt->type == 'masuk' ? 'Hutang' : 'Piutang' }}
                                        </span>
                                    </td>
                                    <td class="py-3 fw-semibold">Rp {{ number_format($debt->amount, 0, ',', '.') }}</td>
                                    <td class="py-3 text-danger fw-bold">Rp {{ number_format($debt->remaining_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-end">
                                        <span class="badge {{ $debt->status == 'lunas' ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill">
                                            {{ ucfirst($debt->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada catatan hutang
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Debt Trend Chart
        const trendCtx = document.getElementById('debtTrendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [
                    {
                        label: 'Hutang Masuk',
                        data: {!! json_encode($chartMasuk) !!},
                        borderColor: '#f72585',
                        backgroundColor: 'rgba(247, 37, 133, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Piutang (Hutang Keluar)',
                        data: {!! json_encode($chartKeluar) !!},
                        borderColor: '#4cc9f0',
                        backgroundColor: 'rgba(76, 201, 240, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                }
            }
        });

        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Belum Lunas', 'Lunas'],
                datasets: [{
                    data: [{{ $belumLunasCount }}, {{ $lunasCount }}],
                    backgroundColor: ['#ffc107', '#198754'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endsection
@endsection
