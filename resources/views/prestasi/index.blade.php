@extends('layouts.app')

@section('title', 'Prestasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-medal me-2"></i>Daftar Prestasi</h4>
    @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
    <a href="{{ route('prestasi.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Tambah Prestasi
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
                        <th>Nama Prestasi</th>
                        <th>Tingkat</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($prestasis as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->anggota->user->name ?? '-' }}</td>
                        <td><strong>{{ $item->nama_prestasi }}</strong></td>
                        <td>
                            @php
                                $levelMap = [
                                    'Lokal' => ['class' => 'secondary', 'icon' => 'award'],
                                    'Nasional' => ['class' => 'primary', 'icon' => 'flag'],
                                    'Internasional' => ['class' => 'warning', 'icon' => 'globe'],
                                ];
                                $level = $levelMap[$item->tingkat] ?? ['class' => 'secondary', 'icon' => 'medal'];
                            @endphp
                            <span class="badge-status bg-{{ $level['class'] }}">
                                <i class="fas fa-{{ $level['icon'] }} me-1"></i>
                                {{ $item->tingkat }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                        <td>{{ Str::limit($item->deskripsi, 30) ?: '-' }}</td>
                        @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
                            <td class="text-end">
                                <a href="{{ route('prestasi.edit', $item->id) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('prestasi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus prestasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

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
    .bg-primary { background-color: #3498db !important; color: #fff; }
    .bg-warning { background-color: #f39c12 !important; color: #fff; }
    .bg-success { background-color: #00b894 !important; color: #fff; }
    .bg-secondary { background-color: #6c757d !important; color: #fff; }
    .bg-danger { background-color: #e74c6f !important; color: #fff; }
    .btn-sm {
        padding: 4px 10px;
        font-size: 0.8rem;
        border-radius: 30px;
    }
</style>
@endsection