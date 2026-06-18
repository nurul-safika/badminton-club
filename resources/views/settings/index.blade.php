@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="fas fa-cog me-2"></i> Pengaturan
    </div>
    <div class="card-body">
        <p class="text-muted">Halaman pengaturan masih dalam pengembangan.</p>
        <p>Nama: {{ $user->name }}</p>
        <p>Email: {{ $user->email }}</p>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>
@endsection