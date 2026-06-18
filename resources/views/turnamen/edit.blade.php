@extends('layouts.app')

@section('title', 'Edit Turnamen')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-edit me-2"></i>Edit Turnamen</h4>
    <a href="{{ route('turnamen.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('turnamen.update', $turnamen->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label">Nama Turnamen <span class="text-danger">*</span></label>
                    <input type="text" name="nama_turnamen" class="form-control" value="{{ $turnamen->nama_turnamen }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" class="form-select" required>
                        <option value="Tunggal" {{ $turnamen->kategori == 'Tunggal' ? 'selected' : '' }}>Tunggal</option>
                        <option value="Ganda" {{ $turnamen->kategori == 'Ganda' ? 'selected' : '' }}>Ganda</option>
                        <option value="Beregu" {{ $turnamen->kategori == 'Beregu' ? 'selected' : '' }}>Beregu</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ $turnamen->tanggal_mulai }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ $turnamen->tanggal_selesai }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Akan Datang" {{ $turnamen->status == 'Akan Datang' ? 'selected' : '' }}>Akan Datang</option>
                        <option value="Berlangsung" {{ $turnamen->status == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="Selesai" {{ $turnamen->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Perbarui
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection