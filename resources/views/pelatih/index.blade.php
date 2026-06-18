@extends('layouts.app')

@section('page_title', 'Manajemen Pelatih')
@section('title', 'Manajemen Pelatih')

@section('content')
<!-- Header -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <div class="search-wrapper">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="form-control search-input" placeholder="Cari nama atau spesialisasi..." id="searchInput">
        </div>
        <a href="{{ route('pelatih.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah
        </a>
    </div>
</div>

<p class="text-muted small mb-3"><i class="fas fa-chalkboard-teacher me-1"></i> {{ $pelatihs->count() }} pelatih terdaftar</p>

<!-- Grid Card -->
<div class="row g-4" id="pelatihGrid">
    @forelse($pelatihs as $pelatih)
    <div class="col-12 col-md-6 col-lg-4 pelatih-card">
        <div class="card h-100">
            <div class="card-body">
                <!-- Header: Avatar + Nama + Spesialisasi -->
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="avatar-lg">
                        {{ substr($pelatih->user->name ?? 'P', 0, 1) }}
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-0">{{ $pelatih->user->name ?? 'Nama tidak tersedia' }}</h5>
                        <span class="badge-category">{{ $pelatih->spesialisasi ?? 'Umum' }}</span>
                        <div class="mt-2">
                            <span class="badge-status bg-{{ $pelatih->status == 'Aktif' ? 'success-soft' : 'warning-soft' }}">
                                <i class="fas fa-{{ $pelatih->status == 'Aktif' ? 'circle' : 'exclamation-triangle' }}" style="font-size:0.5rem;"></i>
                                {{ $pelatih->status }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Detail Info (seperti gambar) -->
                <div class="detail-info">
                    <div class="detail-row">
                        <span class="detail-label">Anggota Binaan</span>
                        <span class="detail-value">{{ $pelatih->anggotas->count() ?? 0 }} orang</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">No. HP</span>
                        <span class="detail-value">{{ $pelatih->telepon ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Bergabung</span>
                        <span class="detail-value">
                            {{ $pelatih->created_at ? \Carbon\Carbon::parse($pelatih->created_at)->format('d M Y') : '-' }}
                        </span>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('pelatih.show', $pelatih->id) }}" class="btn btn-sm btn-info" title="Detail">
                        <i class="fas fa-eye me-1"></i> Detail
                    </a>
                    <a href="{{ route('pelatih.edit', $pelatih->id) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <form action="{{ route('pelatih.destroy', $pelatih->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus pelatih ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                            <i class="fas fa-trash me-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">
        <i class="fas fa-chalkboard-teacher fa-3x d-block mb-3"></i>
        Belum ada data pelatih.
    </div>
    @endforelse
</div>

<style>
    /* ===== TAMPILAN CARD ===== */
    .pelatih-card .card {
        background: #e8e8ef;
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 20px;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        height: 100%;
    }
    .pelatih-card .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(0,184,148,0.15);
    }
    .pelatih-card .card-body {
        padding: 24px 20px 20px;
    }

    /* Avatar */
    .avatar-lg {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00b894, #00cec9);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 1.4rem;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    /* Badge spesialisasi */
    .badge-category {
        padding: 4px 14px;
        border-radius: 30px;
        background: rgba(0, 184, 148, 0.12);
        color: #00b894;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-block;
    }

    /* Badge status */
    .badge-status {
        padding: 4px 14px;
        border-radius: 30px;
        font-size: 0.75rem;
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

    /* Detail info (label & value) */
    .detail-info {
        background: rgba(255,255,255,0.03);
        border-radius: 12px;
        padding: 12px 16px;
        margin-top: 8px;
    }
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border-bottom: 1px solid rgba(255,255,255,0.04);
    }
    .detail-row:last-child {
        border-bottom: none;
    }
    .detail-label {
        color: #0e0d0d;
        font-size: 0.8rem;
        font-weight: 400;
    }
    .detail-value {
        color: #212529;
        font-size: 0.85rem;
        font-weight: 500;
    }

    /* Tombol aksi */
    .btn-sm {
        padding: 6px 16px;
        font-size: 0.75rem;
        border-radius: 30px;
        border: none;
        font-weight: 500;
    }
    .btn-info {
        background: rgba(0,206,209,0.12) !important;
        color: #00cec9 !important;
    }
    .btn-info:hover {
        background: rgba(0,206,209,0.25) !important;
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

    /* Search bar */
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
        font-size: 0.8rem;
    }
    .search-wrapper .search-input {
        background: #12121e;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 30px;
        padding: 8px 18px 8px 40px;
        color: #e0e0e0;
        font-size: 0.8rem;
        width: 100%;
        transition: border 0.3s;
    }
    .search-wrapper .search-input:focus {
        border-color: #00b894;
        box-shadow: 0 0 0 2px rgba(0,184,148,0.1);
        outline: none;
    }
    .search-wrapper .search-input::placeholder {
        color: #666;
        font-size: 0.75rem;
    }
    .btn-primary.btn-sm {
        background: linear-gradient(135deg, #00b894, #00cec9);
        border: none;
        padding: 8px 16px;
        font-size: 0.85rem;
        border-radius: 40px;
    }
    .btn-primary.btn-sm:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(0,184,148,0.3);
    }

    /* Responsive */
    @media (max-width: 576px) {
        .avatar-lg {
            width: 44px;
            height: 44px;
            font-size: 1.1rem;
        }
        .pelatih-card .card-body {
            padding: 16px;
        }
        .search-wrapper {
            min-width: 140px;
        }
        .detail-info {
            padding: 10px 12px;
        }
        .detail-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }
        .btn-sm {
            padding: 4px 10px;
            font-size: 0.7rem;
        }
    }
</style>

@push('scripts')
<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const input = this.value.toLowerCase();
        const cards = document.querySelectorAll('.pelatih-card');
        cards.forEach(card => {
            const text = card.textContent.toLowerCase();
            card.style.display = text.includes(input) ? '' : 'none';
        });
    });
</script>
@endpush
@endsection