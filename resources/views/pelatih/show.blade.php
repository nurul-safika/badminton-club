@extends('layouts.app')

@section('page_title', 'Detail Pelatih')
@section('title', 'Detail Pelatih')

@section('content')
<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chalkboard-teacher me-2"></i> Detail Pelatih
                <a href="{{ route('pelatih.index') }}" class="btn btn-sm btn-outline-secondary float-end">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="avatar-lg">
                        {{ substr($pelatih->user->name ?? 'P', 0, 1) }}
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">{{ $pelatih->user->name }}</h4>
                        <span class="badge-category">{{ $pelatih->spesialisasi }}</span>
                        <span class="badge-status bg-{{ $pelatih->status == 'Aktif' ? 'success-soft' : 'warning-soft' }}">
                            <i class="fas fa-{{ $pelatih->status == 'Aktif' ? 'circle' : 'exclamation-triangle' }}"></i>
                            {{ $pelatih->status }}
                        </span>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-label">No. HP</span>
                            <span class="info-value">{{ $pelatih->telepon ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-label">Bergabung</span>
                            <span class="info-value">{{ $pelatih->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-label">Anggota Binaan</span>
                            <span class="info-value">{{ $pelatih->anggotas->count() }} orang</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Anggota Binaan -->
        <div class="card mt-4">
            <div class="card-header">
                <i class="fas fa-users me-2"></i> Anggota Binaan ({{ $pelatih->anggotas->count() }})
            </div>
            <div class="card-body">
                @if($pelatih->anggotas->count())
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Level</th>
                                    <th>No. HP</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pelatih->anggotas as $anggota)
                                <tr>
                                    <td>{{ $anggota->user->name }}</td>
                                    <td>{{ $anggota->level }}</td>
                                    <td>{{ $anggota->telepon }}</td>
                                    <td><span class="badge-status bg-{{ $anggota->status == 'Aktif' ? 'success-soft' : 'warning-soft' }}">{{ $anggota->status }}</span></td>
                                    <td class="text-end">
                                        <form action="{{ route('pelatih.remove', [$pelatih->id, $anggota->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus anggota ini dari binaan?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-user-minus"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">Belum ada anggota binaan.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Kanan: Tambah Anggota -->
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-plus me-2"></i> Tambah Anggota Binaan
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('pelatih.assign', $pelatih->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Anggota</label>
                        <select name="anggota_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($anggotaTersedia as $anggota)
                                <option value="{{ $anggota->id }}">{{ $anggota->user->name }} ({{ $anggota->level }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-1"></i> Tambahkan
                    </button>
                </form>

                @if($anggotaTersedia->count() == 0)
                    <p class="text-muted small mt-2">Semua anggota sudah memiliki pelatih.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00b894, #00cec9);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 1.8rem;
    text-transform: uppercase;
}
.badge-category {
    padding: 4px 14px;
    border-radius: 30px;
    background: rgba(0,184,148,0.12);
    color: #00b894;
    font-size: 0.8rem;
    font-weight: 500;
}
.badge-status {
    padding: 4px 14px;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.badge-status.bg-success-soft { background:rgba(0,184,148,0.12); color:#00b894; }
.badge-status.bg-warning-soft { background:rgba(243,156,18,0.12); color:#f39c12; }
.info-box {
    background: rgba(255,255,255,0.03);
    border-radius: 12px;
    padding: 12px 16px;
}
.info-label { display: block; color: #888; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; }
.info-value { display: block; color: #e0e0e0; font-weight: 600; font-size: 1.1rem; margin-top: 2px; }
.btn-sm { padding: 4px 10px; font-size: 0.7rem; border-radius: 30px; border: none; }
.btn-danger { background: rgba(231,76,111,0.12); color: #e74c6f; }
.btn-danger:hover { background: rgba(231,76,111,0.25); }
</style>
@endsection