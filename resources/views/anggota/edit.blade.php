@extends('layouts.app')
@section('title', 'Edit Anggota')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-user-edit me-2"></i>Edit Anggota</h4>
    <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="{{ $anggota->user->name }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ $anggota->user->email }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ $anggota->telepon }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Level</label>
                    <select name="level" class="form-select">
                        <option value="Pemula" {{ $anggota->level=='Pemula'?'selected':'' }}>Pemula</option>
                        <option value="Menengah" {{ $anggota->level=='Menengah'?'selected':'' }}>Menengah</option>
                        <option value="Lanjutan" {{ $anggota->level=='Lanjutan'?'selected':'' }}>Lanjutan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="Putra" {{ $anggota->jenis_kelamin=='Putra'?'selected':'' }}>Putra</option>
                        <option value="Putri" {{ $anggota->jenis_kelamin=='Putri'?'selected':'' }}>Putri</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Aktif" {{ $anggota->status=='Aktif'?'selected':'' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ $anggota->status=='Tidak Aktif'?'selected':'' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Perbarui</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection