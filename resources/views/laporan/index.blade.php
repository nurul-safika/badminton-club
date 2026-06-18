@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-0"><i class="fas fa-file-alt me-2"></i>Laporan</h4>
        <p class="text-muted">Rekap data dan statistik klub</p>
    </div>
</div>

<div class="row g-4">
    <!-- Statistik Cards -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="icon"><i class="fas fa-calendar-check"></i></div>
            <div class="info">
                <h5>Total Sesi Latihan</h5>
                <h2>{{ $totalSesiLatihan }}</h2>
                <small>sesi / bulan</small>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="icon"><i class="fas fa-percent"></i></div>
            <div class="info">
                <h5>Rata-rata Kehadiran</h5>
                <h2>{{ $rataKehadiran }}%</h2>
                <small>dari total anggota</small>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="icon"><i class="fas fa-user-check"></i></div>
            <div class="info">
                <h5>Anggota Aktif</h5>
                <h2>{{ $anggotaAktif }}</h2>
                <small>dari {{ $totalAnggota }} total</small>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="icon"><i class="fas fa-medal"></i></div>
            <div class="info">
                <h5>Prestasi Diraih</h5>
                <h2>{{ $prestasiTahunIni }}</h2>
                <small>prestasi tahun ini</small>
            </div>
        </div>
    </div>

    <!-- Grafik Kehadiran Bulanan -->
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-bar me-2"></i> Rekap Kehadiran Bulanan
                <small class="text-muted">Total sesi hadir vs absen</small>
            </div>
            <div class="card-body">
                <canvas id="kehadiranBulananChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <!-- Grafik Perkembangan Anggota -->
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-line me-2"></i> Perkembangan Anggota
                <small class="text-muted">Pertumbuhan jumlah anggota aktif</small>
            </div>
            <div class="card-body">
                <canvas id="pertumbuhanAnggotaChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <!-- Rekapitulasi per Kategori -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-table me-2"></i> Rekapitulasi per Kategori
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>KATEGORI</th>
                                <th>TOTAL</th>
                                <th>HADIR</th>
                                <th>ABSEN</th>
                                <th>TINGKAT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategori as $kat)
                            <tr>
                                <td><strong>{{ $kat['nama'] }}</strong></td>
                                <td>{{ $kat['total'] }}</td>
                                <td>{{ $kat['hadir'] }}</td>
                                <td>{{ $kat['absen'] }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 6px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $kat['persentase'] }}%"></div>
                                        </div>
                                        <span class="text-muted" style="font-size:0.8rem; min-width:40px;">{{ $kat['persentase'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Anggota Kehadiran Terbaik -->
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-crown me-2"></i> Anggota Kehadiran Terbaik
            </div>
            <div class="card-body">
                @if($topAnggota->count())
                    <ul class="list-unstyled">
                        @foreach($topAnggota as $anggota)
                        <li class="mb-3 d-flex align-items-center gap-3">
                            <div class="avatar-sm">
                                {{ substr($anggota->user->name ?? 'A', 0, 1) }}
                            </div>
                            <div class="flex-grow-1">
                                <strong>{{ $anggota->user->name ?? '-' }}</strong>
                                <div class="progress" style="height: 4px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $anggota->persentase }}%"></div>
                                </div>
                            </div>
                            <span class="fw-bold text-success">{{ $anggota->persentase }}%</span>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted text-center">Belum ada data kehadiran.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Info tambahan -->
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i> Ringkasan
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 rounded" style="background: rgba(0,184,148,0.05);">
                            <h6 class="text-muted">Total Anggota</h6>
                            <h3 class="mb-0">{{ $totalAnggota }}</h3>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded" style="background: rgba(0,206,201,0.05);">
                            <h6 class="text-muted">Aktif</h6>
                            <h3 class="mb-0">{{ $anggotaAktif }}</h3>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded" style="background: rgba(243,156,18,0.05);">
                            <h6 class="text-muted">Prestasi</h6>
                            <h3 class="mb-0">{{ $prestasiTahunIni }}</h3>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded" style="background: rgba(231,76,111,0.05);">
                            <h6 class="text-muted">Kehadiran</h6>
                            <h3 class="mb-0">{{ $rataKehadiran }}%</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Grafik Kehadiran Bulanan
        const ctx1 = document.getElementById('kehadiranBulananChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartKehadiran['labels']) !!},
                datasets: [{
                    label: 'Hadir',
                    data: {!! json_encode($chartKehadiran['hadir']) !!},
                    backgroundColor: '#00b894',
                    borderRadius: 6,
                }, {
                    label: 'Absen',
                    data: {!! json_encode($chartKehadiran['absen']) !!},
                    backgroundColor: '#e74c6f',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: { color: '#e0e0e0' }
                    }
                },
                scales: {
                    y: {
                        ticks: { color: '#aaa' },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    },
                    x: {
                        ticks: { color: '#aaa' },
                        grid: { display: false }
                    }
                }
            }
        });

        // Grafik Pertumbuhan Anggota
        const ctx2 = document.getElementById('pertumbuhanAnggotaChart').getContext('2d');
        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartAnggota['labels']) !!},
                datasets: [{
                    label: 'Anggota Baru',
                    data: {!! json_encode($chartAnggota['data']) !!},
                    borderColor: '#00cec9',
                    backgroundColor: 'rgba(0,206,201,0.1)',
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#00cec9'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: { color: '#e0e0e0' }
                    }
                },
                scales: {
                    y: {
                        ticks: { color: '#aaa' },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    },
                    x: {
                        ticks: { color: '#aaa' },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush

<style>
.avatar-sm {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00b894, #00cec9);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 0.85rem;
    text-transform: uppercase;
    flex-shrink: 0;
}
</style>
@endsection