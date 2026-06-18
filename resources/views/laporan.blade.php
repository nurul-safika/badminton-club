@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="fw-bold mb-4"><i class="fas fa-file-alt me-2"></i>Laporan Klub</h4>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Total Anggota</h5>
                <h2 class="text-gradient">{{ $totalAnggota }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Total Pelatih</h5>
                <h2 class="text-gradient">{{ $totalPelatih }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Total Jadwal</h5>
                <h2 class="text-gradient">{{ $totalJadwal }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Total Turnamen</h5>
                <h2 class="text-gradient">{{ $totalTurnamen }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Total Absensi</h5>
                <h2 class="text-gradient">{{ $totalAbsensi }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Total Prestasi</h5>
                <h2 class="text-gradient">{{ $totalPrestasi }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection