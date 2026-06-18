@extends('layouts.app')

@section('title', 'Absensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-clipboard-list me-2"></i>Daftar Absensi</h4>
    @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
        <a href="{{ route('absensi.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Absensi
        </a>
    @endif
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Anggota</th>
                        <th>Jadwal</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($absensis as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->anggota->user->name ?? '-' }}</strong></td>
                        <td>{{ $item->jadwalLatihan->hari ?? '-' }} ({{ $item->jadwalLatihan->jam_mulai ?? '' }})</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                        <td>
                            @php
                                $statusClass = match($item->status_kehadiran) {
                                    'Hadir' => 'success',
                                    'Izin' => 'warning',
                                    'Sakit' => 'info',
                                    'Alpha' => 'danger',
                                    default => 'secondary',
                                };
                                $icon = match($item->status_kehadiran) {
                                    'Hadir' => 'check',
                                    'Izin' => 'clock',
                                    'Sakit' => 'medkit',
                                    'Alpha' => 'times',
                                    default => 'question',
                                };
                            @endphp
                            <span class="badge-status bg-{{ $statusClass }}">
                                <i class="fas fa-{{ $icon }} me-1"></i>
                                {{ $item->status_kehadiran }}
                            </span>
                        </td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
                            <td class="text-end">
                                <a href="{{ route('absensi.edit', $item->id) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('absensi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus absensi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- CSS tambahan untuk konsistensi --}}
<style>
    .badge-status {
        padding: 6px 14px;
        border-radius: 50px;
        font-weight: 500;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-status i {
        font-size: 0.7rem;
    }
    .bg-warning { background-color: #f39c12 !important; color: #fff; }
    .bg-success { background-color: #00b894 !important; color: #fff; }
    .bg-danger { background-color: #e74c6f !important; color: #fff; }
    .bg-info { background-color: #00cec9 !important; color: #fff; }
    .bg-secondary { background-color: #6c757d !important; color: #fff; }
    .btn-sm {
        padding: 4px 10px;
        font-size: 0.8rem;
        border-radius: 30px;
    }
</style>
@endsection