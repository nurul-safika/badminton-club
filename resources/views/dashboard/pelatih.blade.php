@extends('layouts.app')

@section('title', 'Dashboard Pelatih')

@section('content')
<div class="row g-4">
    <!-- Statistik Cards (3 buah) -->
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="icon"><i class="fas fa-calendar-check"></i></div>
            <div class="info">
                <h5>Sesi Latihan Minggu Ini</h5>
                <h2>{{ $totalSesiMingguIni ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="icon"><i class="fas fa-users"></i></div>
            <div class="info">
                <h5>Anggota Binaan</h5>
                <h2>{{ $totalAnggota ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="icon"><i class="fas fa-percent"></i></div>
            <div class="info">
                <h5>Rata-rata Kehadiran</h5>
                <h2>{{ $rataKehadiran ?? 0 }}%</h2>
            </div>
        </div>
    </div>
</div>

<!-- Dua Kolom: Jadwal & Anggota -->
<div class="row g-4 mt-2">
    <!-- Kolom Kiri: Jadwal Latihan Minggu Ini -->
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-calendar-alt me-2"></i> Jadwal Latihan Minggu Ini
            </div>
            <div class="card-body">
                @if(isset($jadwalMingguIni) && $jadwalMingguIni->count())
                    @foreach($jadwalMingguIni as $jadwal)
                    <div class="d-flex align-items-start gap-3 mb-3 pb-3 border-bottom border-secondary">
                        <div class="bg-primary bg-opacity-10 rounded p-2 text-center" style="min-width: 60px;">
                            <strong style="font-size: 1.2rem;">{{ strtoupper(substr($jadwal->hari, 0, 3)) }}</strong>
                        </div>
                        <div class="flex-grow-1">
                            <strong>{{ $jadwal->hari }}</strong><br>
                            <small class="text-muted">
                                {{ $jadwal->jam_mulai }} – {{ $jadwal->jam_selesai }} · 
                                {{ $jadwal->pelatih->user->name ?? '-' }}
                            </small>
                            <div>
                                <span class="badge bg-secondary">{{ $jadwal->lokasi }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Belum ada jadwal minggu ini.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Anggota Binaan — Kehadiran -->
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-graduate me-2"></i> Anggota Binaan — Kehadiran
            </div>
            <div class="card-body">
                @if(isset($topAnggota) && $topAnggota->count())
                    @foreach($topAnggota as $anggota)
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar-sm bg-success text-white d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; font-weight: 700; text-transform: uppercase;">
                            {{ substr($anggota->user->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <span><strong>{{ $anggota->user->name ?? '-' }}</strong></span>
                                <span class="text-success fw-bold">{{ $anggota->persentase }}%</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $anggota->persentase }}%;"></div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Belum ada data kehadiran.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #00b894, #00cec9);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 0.9rem;
    text-transform: uppercase;
    flex-shrink: 0;
}
</style>
@endsection