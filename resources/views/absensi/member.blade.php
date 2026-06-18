@extends('layouts.app')

@section('page_title', 'Absensi Saya')
@section('title', 'Absensi Saya')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="fw-bold mb-1"><i class="fas fa-clipboard-list me-2"></i>Absensi</h4>
        <p class="text-muted">Riwayat kehadiran Latihan Anda</p>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-check me-2"></i> Absensi Saya
                <small class="text-muted ms-2">Riwayat kehadiran Latihan</small>
            </div>
            <div class="card-body">
                <!-- Statistik -->
                <div class="row g-3 mb-4">
                    <div class="col-4 col-md-3">
                        <div class="p-3 rounded text-center" style="background: rgba(0,184,148,0.05); border:1px solid rgba(0,184,148,0.08);">
                            <small class="text-muted d-block">Total Sesi</small>
                            <h3 class="fw-bold mb-0">{{ $totalSesi }}</h3>
                        </div>
                    </div>
                    <div class="col-4 col-md-3">
                        <div class="p-3 rounded text-center" style="background: rgba(0,184,148,0.05); border:1px solid rgba(0,184,148,0.08);">
                            <small class="text-muted d-block">Hadir</small>
                            <h3 class="fw-bold mb-0 text-success">{{ $totalHadir }}</h3>
                        </div>
                    </div>
                    <div class="col-4 col-md-3">
                        <div class="p-3 rounded text-center" style="background: rgba(0,184,148,0.05); border:1px solid rgba(0,184,148,0.08);">
                            <small class="text-muted d-block">Absen / Izin</small>
                            <h3 class="fw-bold mb-0 text-danger">{{ $totalAbsen }}</h3>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="p-3 rounded text-center" style="background: rgba(0,184,148,0.05); border:1px solid rgba(0,184,148,0.08);">
                            <small class="text-muted d-block">Kehadiran</small>
                            <h3 class="fw-bold mb-0" style="color: #00b894;">{{ $persentase }}%</h3>
                        </div>
                    </div>
                </div>

                <!-- Tabel Riwayat -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>TANGGAL</th>
                                <th>HARI</th>
                                <th>SESI</th>
                                <th>GOR</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($absensis as $absensi)
                            <tr>
                                <td>{{ $absensi->tanggal->format('d M Y') }}</td>
                                <td>{{ $absensi->jadwalLatihan->hari ?? '-' }}</td>
                                <td>
                                    {{ $absensi->jadwalLatihan->jam_mulai ?? '' }} – 
                                    {{ $absensi->jadwalLatihan->jam_selesai ?? '' }}
                                </td>
                                <td>{{ $absensi->jadwalLatihan->lokasi ?? '-' }}</td>
                                <td>
                                    @php
                                        $statusClass = match($absensi->status_kehadiran) {
                                            'Hadir' => 'success',
                                            'Izin' => 'warning',
                                            'Sakit' => 'info',
                                            'Alpha' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge-status bg-{{ $statusClass }}-soft">
                                        <i class="fas fa-{{ $absensi->status_kehadiran == 'Hadir' ? 'check' : 'times' }} me-1"></i>
                                        {{ $absensi->status_kehadiran }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-calendar-alt fa-2x d-block mb-2"></i>
                                    Belum ada riwayat absensi.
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

<style>
    .badge-status {
        padding: 4px 14px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-status.bg-success-soft {
        background: rgba(0,184,148,0.12) !important;
        color: #00b894;
    }
    .badge-status.bg-warning-soft {
        background: rgba(243,156,18,0.12) !important;
        color: #f39c12;
    }
    .badge-status.bg-info-soft {
        background: rgba(0,206,201,0.12) !important;
        color: #00cec9;
    }
    .badge-status.bg-danger-soft {
        background: rgba(231,76,111,0.12) !important;
        color: #e74c6f;
    }
    .badge-status.bg-secondary-soft {
        background: rgba(108,117,125,0.12) !important;
        color: #6c757d;
    }
    .table thead th {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #999;
        padding: 10px 12px;
        border-bottom: 2px solid rgba(255,255,255,0.05);
    }
    .table tbody td {
        font-size: 0.85rem;
        padding: 10px 12px;
        vertical-align: middle;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    }
    .table tbody tr:hover {
        background: rgba(0,184,148,0.02);
    }
</style>
@endsection