@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    /* Tema putih untuk dashboard */
    .dashboard-white .card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        border-radius: 16px;
    }
    .dashboard-white .card-header {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        color: #1f2937;
        font-weight: 600;
        padding: 16px 20px;
        border-radius: 16px 16px 0 0;
    }
    .dashboard-white .card-body {
        padding: 20px;
        color: #1f2937;
    }
    .dashboard-white .stat-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }
    .dashboard-white .stat-card .icon {
        background: #eef2ff;
        color: #4f46e5;
    }
    .dashboard-white .stat-card .info h5 {
        color: #6b7280;
        font-size: 0.9rem;
        font-weight: 500;
    }
    .dashboard-white .stat-card .info h2 {
        color: #1f2937;
        font-weight: 700;
    }
    .dashboard-white .stat-card .info small {
        color: #9ca3af;
    }
    .dashboard-white .table {
        color: #1f2937;
        font-size: 0.9rem;
    }
    .dashboard-white .table thead th {
        border-bottom: 2px solid #e5e7eb;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
    }
    .dashboard-white .table tbody td {
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }
    .dashboard-white .table tbody tr:hover {
        background: #f9fafb;
    }
    .dashboard-white .badge-status {
        padding: 4px 12px;
        border-radius: 50px;
        font-weight: 500;
        font-size: 0.7rem;
    }
    .dashboard-white .text-muted {
        color: #6b7280 !important;
    }
    .dashboard-white .progress {
        background: #e5e7eb;
        height: 8px;
        border-radius: 10px;
    }
    .dashboard-white .progress-bar {
        background: #4f46e5;
        border-radius: 10px;
    }
    /* Hapus background gelap pada container utama */
    .dashboard-white .main-content {
        background: #f3f4f6 !important;
    }
    .dashboard-white .container-fluid {
        background: #f3f4f6 !important;
        padding-top: 20px !important;
    }
    /* Atur ulang warna grafik agar terlihat jelas di latar putih */
    .dashboard-white canvas {
        background: #ffffff;
        border-radius: 8px;
        padding: 8px 0;
    }
</style>
@endpush

@section('content')
<div class="dashboard-white">
    <div class="row g-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="icon"><i class="fas fa-users"></i></div>
                <div class="info">
                    <h5>Total Anggota</h5>
                    <h2>{{ $totalAnggota ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon" style="width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:#fef3c7;color:#d97706;">
                        <i class="fas fa-chalkboard-teacher fa-lg"></i>
                    </div>
                    <div class="info">
                        <h5>Pelatih Aktif</h5>
                        <h2>{{ $pelatihAktif ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon" style="width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:#dbeafe;color:#2563eb;">
                        <i class="fas fa-calendar-check fa-lg"></i>
                    </div>
                    <div class="info">
                        <h5>Sesi Latihan / Bulan</h5>
                        <h2>{{ $sesiLatihanBulanIni ?? 0 }}</h2>
                        <small class="text-muted">Jadwal aktif</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon" style="width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:#d1fae5;color:#059669;">
                        <i class="fas fa-percent fa-lg"></i>
                    </div>
                    <div class="info">
                        <h5>Rata-rata Kehadiran</h5>
                        <h2>{{ $rataKehadiran ?? 0 }}%</h2>
                        <small class="text-muted">Bulan ini</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik 1: Kehadiran 6 Minggu -->
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-2 text-primary"></i> Kehadiran 6 Minggu Terakhir
                </div>
                <div class="card-body">
                    <canvas id="kehadiranChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <!-- Grafik 2: Pertumbuhan Anggota -->
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-line me-2 text-success"></i> Pertumbuhan Anggota (6 bulan)
                </div>
                <div class="card-body">
                    <canvas id="pertumbuhanChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <!-- Jadwal Mendatang -->
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-calendar-alt me-2 text-warning"></i> Jadwal Latihan Mendatang
                </div>
                <div class="card-body">
                    @if($jadwalMendatang->count())
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Hari</th>
                                        <th>Jam</th>
                                        <th>Pelatih</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jadwalMendatang as $jadwal)
                                    <tr>
                                        <td><span class="badge bg-light text-dark">{{ $jadwal->hari }}</span></td>
                                        <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                                        <td>{{ $jadwal->pelatih->user->name ?? '-' }}</td>
                                        <td>{{ $jadwal->lokasi }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Belum ada jadwal.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Anggota Terbaru -->
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-plus me-2 text-info"></i> Anggota Terbaru
                </div>
                <div class="card-body">
                    @if($anggotaTerbaru->count())
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Level</th>
                                        <th>Bergabung</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($anggotaTerbaru as $anggota)
                                    <tr>
                                        <td>{{ $anggota->user->name }}</td>
                                        <td>{{ $anggota->level }}</td>
                                        <td>{{ $anggota->created_at->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge-status bg-{{ $anggota->status == 'Aktif' ? 'success' : 'secondary' }} text-white">
                                                {{ $anggota->status }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Belum ada anggota.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Turnamen Mendatang + Kehadiran Bulan Ini -->
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-trophy me-2 text-danger"></i> Turnamen Mendatang
                </div>
                <div class="card-body">
                    @if($turnamenMendatang->count())
                        <ul class="list-unstyled">
                            @foreach($turnamenMendatang as $turnamen)
                            <li class="mb-2 border-bottom pb-2">
                                <strong>{{ $turnamen->nama_turnamen }}</strong><br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($turnamen->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($turnamen->tanggal_selesai)->format('d M Y') }}</small>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center">Tidak ada turnamen mendatang.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Card Kehadiran Bulan Ini -->
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-clipboard-check me-2 text-success"></i> Kehadiran Bulan Ini
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0">{{ $hadirBulanIni ?? 0 }}</h5>
                            <small class="text-muted">Total Hadir</small>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $rataKehadiran ?? 0 }}%</h5>
                            <small class="text-muted">Rata-rata</small>
                        </div>
                    </div>
                    <div class="progress mt-3">
                        <div class="progress-bar" role="progressbar" style="width: {{ $rataKehadiran ?? 0 }}%;" aria-valuenow="{{ $rataKehadiran ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Grafik Kehadiran
        const ctx1 = document.getElementById('kehadiranChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartKehadiran['labels'] ?? []) !!},
                datasets: [{
                    label: 'Total Kehadiran',
                    data: {!! json_encode($chartKehadiran['data'] ?? []) !!},
                    backgroundColor: '#4f46e5',
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#6b7280' },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        ticks: { color: '#6b7280' },
                        grid: { display: false }
                    }
                }
            }
        });

        // Grafik Pertumbuhan Anggota
        const ctx2 = document.getElementById('pertumbuhanChart').getContext('2d');
        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartPertumbuhan['labels'] ?? []) !!},
                datasets: [{
                    label: 'Anggota Baru',
                    data: {!! json_encode($chartPertumbuhan['data'] ?? []) !!},
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.1)',
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#059669',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#6b7280' },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        ticks: { color: '#6b7280' },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush