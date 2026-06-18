@extends('layouts.app')

@section('page_title', 'Jadwal Latihan')
@section('title', 'Jadwal Latihan')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <div class="search-wrapper">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="form-control search-input" placeholder="Cari hari atau lokasi..." id="searchInput">
        </div>
        @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
            <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah
            </a>
        @endif
    </div>
</div>

<p class="text-muted small mb-2"><i class="fas fa-calendar-alt me-1"></i> {{ $jadwals->count() }} jadwal terdaftar</p>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="jadwalTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>HARI</th>
                        <th>TANGGAL</th>
                        <th>JAM MULAI</th>
                        <th>JAM SELESAI</th>
                        <th>PELATIH</th>
                        <th>LOKASI</th>
                        <th>STATUS</th>
                        <th class="text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->hari }}</strong></td>
                        <td>
                            @if($item->tanggal)
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</td>
                        <td>{{ $item->pelatih->user->name ?? '-' }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>
                            <span class="badge-status bg-{{ $item->status == 'Aktif' ? 'success-soft' : 'warning-soft' }}">
                                <i class="fas fa-{{ $item->status == 'Aktif' ? 'circle' : 'exclamation-triangle' }}" style="font-size:.5rem;"></i>
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            @if(in_array(auth()->user()->role, ['admin', 'pelatih']))
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('jadwal.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('jadwal.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus jadwal ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-3">Belum ada jadwal latihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .table thead th {
        font-size: .7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #999;
        padding: 8px 12px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .table tbody td {
        font-size: .85rem;
        padding: 8px 12px;
        vertical-align: middle;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    }
    .badge-status {
        padding: 4px 12px;
        border-radius: 30px;
        font-size: .75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .badge-status.bg-success-soft {
        background: rgba(0,184,148,0.12) !important;
        color: #00b894;
    }
    .badge-status.bg-warning-soft {
        background: rgba(243,156,18,0.12) !important;
        color: #f39c12;
    }
    .btn-sm {
        padding: 4px 10px;
        font-size: .7rem;
        border-radius: 30px;
        border: none;
    }
    .btn-warning {
        background: rgba(243,156,18,0.12) !important;
        color: #f39c12 !important;
    }
    .btn-warning:hover {
        background: rgba(243,156,18,0.25) !important;
    }
    .btn-danger {
        background: rgba(231,76,111,0.12) !important;
        color: #e74c6f !important;
    }
    .btn-danger:hover {
        background: rgba(231,76,111,0.25) !important;
    }
    .search-wrapper {
        position: relative;
        min-width: 200px;
    }
    .search-wrapper .search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #666;
        font-size: .8rem;
    }
    .search-wrapper .search-input {
        background: #12121e;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 30px;
        padding: 8px 18px 8px 40px;
        color: #e0e0e0;
        font-size: .8rem;
        width: 100%;
        transition: border .3s;
    }
    .search-wrapper .search-input:focus {
        border-color: #00b894;
        box-shadow: 0 0 0 2px rgba(0,184,148,0.1);
        outline: none;
    }
    .btn-primary.btn-sm {
        background: linear-gradient(135deg, #00b894, #00cec9);
        border: none;
        padding: 8px 16px;
        font-size: .85rem;
        border-radius: 40px;
    }
</style>

@push('scripts')
<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const input = this.value.toLowerCase();
        const rows = document.querySelectorAll('#jadwalTable tbody tr');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
        });
    });
</script>
@endpush
@endsection