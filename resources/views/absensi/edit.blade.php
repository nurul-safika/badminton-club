@extends('layouts.app')

@section('title', 'Edit Absensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-edit me-2"></i>Edit Absensi</h4>
    <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('absensi.update', $absensi->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label">Anggota <span class="text-danger">*</span></label>
                    <select name="anggota_id" class="form-select" required>
                        @foreach($anggotas as $a)
                            <option value="{{ $a->id }}" {{ $absensi->anggota_id == $a->id ? 'selected' : '' }}>
                                {{ $a->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jadwal <span class="text-danger">*</span></label>
                    <select name="jadwal_latihan_id" class="form-select" required>
                        @foreach($jadwals as $j)
                            <option value="{{ $j->id }}" {{ $absensi->jadwal_latihan_id == $j->id ? 'selected' : '' }}>
                                {{ $j->hari }} - {{ $j->jam_mulai }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" value="{{ $absensi->tanggal }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status Kehadiran <span class="text-danger">*</span></label>
                    <select name="status_kehadiran" class="form-select" required>
                        <option value="Hadir" {{ $absensi->status_kehadiran == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="Izin" {{ $absensi->status_kehadiran == 'Izin' ? 'selected' : '' }}>Izin</option>
                        <option value="Sakit" {{ $absensi->status_kehadiran == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="Alpha" {{ $absensi->status_kehadiran == 'Alpha' ? 'selected' : '' }}>Alpha</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2">{{ $absensi->keterangan }}</textarea>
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