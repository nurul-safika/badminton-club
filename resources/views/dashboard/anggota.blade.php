@extends('layouts.app')

@section('page_title', 'Dashboard Anggota')
@section('title', 'Dashboard Anggota')

@section('content')
@if($anggota)
    <div class="row g-4">
        <!-- Profil Anggota -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-4">
                        <div class="avatar-lg">
                            {{ substr($anggota->user->name ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">{{ $anggota->user->name }}</h4>
                            <p class="text-muted mb-1">
                                Anggota · Kategori {{ $anggota->level }} · No. {{ $anggota->id }}
                            </p>
                            <span class="badge-status bg-success-soft">Aktif</span>
                            <span class="text-muted ms-3">
                                <i class="fas fa-calendar-alt me-1"></i> Bergabung: {{ $anggota->created_at->format('d F Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Cards -->
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="stat-card h-100">
                <div class="icon"><i class="fas fa-percent"></i></div>
                <div class="info">
                    <h5>Kehadiran Bulan Ini</h5>
                    <h2>{{ $persentaseKehadiran }}%</h2>
                    <small>{{ $kehadiranBulanIni }} dari {{ $totalAbsensiBulanIni }} sesi</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="stat-card h-100">
                <div class="icon"><i class="fas fa-calendar-check"></i></div>
                <div class="info">
                    <h5>Sesi Tersisa Minggu Ini</h5>
                    <h2>{{ $sesiTersisa }}</h2>
                    <small>Jadwal yang belum lewat</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="stat-card h-100">
                <div class="icon"><i class="fas fa-medal"></i></div>
                <div class="info">
                    <h5>Prestasi Diraih</h5>
                    <h2>{{ $prestasiDiraih }}</h2>
                    <small>Total prestasi</small>
                </div>
            </div>
        </div>

        <!-- Jadwal Minggu Ini -->
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header"><i class="fas fa-calendar-alt me-2"></i> Jadwal Latihan Minggu Ini</div>
                <div class="card-body">
                    @if($jadwalMingguIni->count())
                        @foreach($jadwalMingguIni as $jadwal)
                        <div class="d-flex align-items-start gap-3 mb-3 pb-3 border-bottom">
                            <div class="bg-primary bg-opacity-10 rounded p-2 text-center" style="min-width:60px;">
                                <strong>{{ strtoupper(substr($jadwal->hari, 0, 3)) }}</strong>
                            </div>
                            <div>
                                <strong>{{ $jadwal->hari }}</strong><br>
                                <small class="text-muted">{{ $jadwal->jam_mulai }} – {{ $jadwal->jam_selesai }} · {{ $jadwal->pelatih->user->name ?? '-' }}</small>
                                <div><span class="badge bg-secondary">{{ $jadwal->lokasi }}</span></div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center">Belum ada jadwal minggu ini.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Riwayat Absensi -->
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header"><i class="fas fa-clock me-2"></i> Riwayat Absensi Terbaru</div>
                <div class="card-body">
                    @if($riwayatAbsensi->count())
                        @foreach($riwayatAbsensi as $absensi)
                        <div class="d-flex align-items-center gap-3 mb-3 pb-2 border-bottom">
                            <div class="bg-secondary bg-opacity-10 rounded p-2 text-center" style="min-width:60px;">
                                <strong>{{ $absensi->tanggal->format('d M') }}</strong>
                            </div>
                            <div>
                                <strong>{{ $absensi->status_kehadiran }}</strong><br>
                                <small class="text-muted">{{ $absensi->jadwalLatihan->jam_mulai ?? '' }} – {{ $absensi->jadwalLatihan->jam_selesai ?? '' }}</small>
                            </div>
                            <span class="badge bg-{{ $absensi->status_kehadiran == 'Hadir' ? 'success' : ($absensi->status_kehadiran == 'Izin' ? 'warning' : 'danger') }}">
                                {{ $absensi->status_kehadiran }}
                            </span>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center">Belum ada riwayat absensi.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Prestasi Terbaru -->
        <div class="col-12">
            <div class="card">
                <div class="card-header"><i class="fas fa-trophy me-2"></i> Prestasi Terbaru</div>
                <div class="card-body">
                    @if($prestasiTerbaru->count())
                        <div class="row g-3">
                            @foreach($prestasiTerbaru as $prestasi)
                            <div class="col-md-4">
                                <div class="p-3 rounded" style="background:rgba(0,184,148,0.05); border:1px solid rgba(0,184,148,0.1);">
                                    <h6 class="mb-1">{{ $prestasi->nama_prestasi }}</h6>
                                    <small class="text-muted">{{ $prestasi->tingkat }} · {{ $prestasi->tanggal->format('M Y') }}</small>
                                    @if($prestasi->deskripsi)
                                        <p class="mb-0 mt-1 small">{{ $prestasi->deskripsi }}</p>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center">Belum ada prestasi yang diraih.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        Data anggota tidak ditemukan. Pastikan Anda sudah terdaftar sebagai anggota. Hubungi admin jika perlu.
    </div>
@endif

<style>
    .avatar-lg {
        width: 70px; height: 70px; border-radius: 50%;
        background: linear-gradient(135deg, #00b894, #00cec9);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 700; font-size: 1.8rem; text-transform: uppercase;
    }
    .badge-status.bg-success-soft {
        background: rgba(0,184,148,0.12) !important;
        color: #00b894;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 500;
    }
</style>
@endsection