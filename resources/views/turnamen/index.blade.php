@extends('layouts.app')

@section('title', 'Turnamen')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-trophy me-2"></i>Daftar Turnamen</h4>
    @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
        <a href="{{ route('turnamen.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Turnamen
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
                        <th>Nama Turnamen</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($turnamens as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->nama_turnamen }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>
                            @php
                                $statusClass = match($item->status) {
                                    'Akan Datang' => 'warning',
                                    'Berlangsung' => 'success',
                                    'Selesai' => 'secondary',
                                    default => 'secondary',
                                };
                            @endphp
                            <span class="badge-status bg-{{ $statusClass }}">
                                <i class="fas fa-{{ $item->status == 'Akan Datang' ? 'clock' : ($item->status == 'Berlangsung' ? 'play' : 'check') }} me-1"></i>
                                {{ $item->status }}
                            </span>
                        </td>
                        @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
                            <td class="text-end">
                                <a href="{{ route('turnamen.edit', $item->id) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('turnamen.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus turnamen ini?')">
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

{{-- Tambahkan CSS tambahan jika perlu --}}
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
    .bg-secondary { background-color: #6c757d !important; color: #fff; }
    .btn-sm {
        padding: 4px 10px;
        font-size: 0.8rem;
        border-radius: 30px;
    }
</style>
@endsection