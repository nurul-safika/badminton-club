@extends('layouts.app')

@section('title', 'Edit Prestasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-edit me-2"></i>Edit Prestasi</h4>
    <a href="{{ route('prestasi.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('prestasi.update', $prestasi->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label">Anggota <span class="text-danger">*</span></label>
                    <select name="anggota_id" class="form-select" required>
                        @foreach($anggotas as $a)
                            <option value="{{ $a->id }}" {{ $prestasi->anggota_id == $a->id ? 'selected' : '' }}>
                                {{ $a->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Prestasi <span class="text-danger">*</span></label>
                    <input type="text" name="nama_prestasi" class="form-control" value="{{ $prestasi->nama_prestasi }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tingkat <span class="text-danger">*</span></label>
                    <select name="tingkat" class="form-select" required>
                        <option value="Lokal" {{ $prestasi->tingkat == 'Lokal' ? 'selected' : '' }}>Lokal</option>
                        <option value="Nasional" {{ $prestasi->tingkat == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                        <option value="Internasional" {{ $prestasi->tingkat == 'Internasional' ? 'selected' : '' }}>Internasional</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" value="{{ $prestasi->tanggal }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2">{{ $prestasi->deskripsi }}</textarea>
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