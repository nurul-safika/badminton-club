@extends('layouts.app')

@section('page_title', 'Tambah Absensi')
@section('title', 'Tambah Absensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Absensi</h4>
    <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('absensi.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <!-- Pilih Anggota -->
                <div class="col-md-6">
                    <label class="form-label">Anggota <span class="text-danger">*</span></label>
                    <select name="anggota_id" class="form-select" required>
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($anggotas as $a)
                            <option value="{{ $a->id }}">{{ $a->user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Pilih Jadwal -->
                <div class="col-md-6">
                    <label class="form-label">Jadwal <span class="text-danger">*</span></label>
                    <select name="jadwal_latihan_id" id="jadwalSelect" class="form-select" required>
                        <option value="">-- Pilih Jadwal --</option>
                        @foreach($jadwals as $j)
                            <option value="{{ $j->id }}" data-hari="{{ $j->hari }}">
                                {{ $j->hari }} · {{ $j->lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal (otomatis) -->
                <div class="col-md-6">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" id="tanggalInput" class="form-control" required>
                    <small class="text-muted" id="tanggalInfo">Tanggal akan otomatis terisi berdasarkan hari jadwal.</small>
                </div>

                <!-- Status Kehadiran -->
                <div class="col-md-6">
                    <label class="form-label">Status Kehadiran <span class="text-danger">*</span></label>
                    <select name="status_kehadiran" class="form-select" required>
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Alpha">Alpha</option>
                    </select>
                </div>

                <!-- Keterangan -->
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan"></textarea>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jadwalSelect = document.getElementById('jadwalSelect');
        const tanggalInput = document.getElementById('tanggalInput');
        const tanggalInfo = document.getElementById('tanggalInfo');

        // Fungsi untuk mendapatkan tanggal berdasarkan hari (minggu ini)
        function getDateByDay(dayName) {
            const daysMap = {
                'Senin': 1,
                'Selasa': 2,
                'Rabu': 3,
                'Kamis': 4,
                'Jumat': 5,
                'Sabtu': 6,
                'Minggu': 0
            };
            const today = new Date();
            const currentDay = today.getDay(); // 0 = Minggu, 1 = Senin, dst
            const targetDay = daysMap[dayName];
            if (targetDay === undefined) return null;

            let diff = targetDay - currentDay;
            // Jika target hari sudah lewat di minggu ini, ambil minggu depan
            if (diff < 0) diff += 7;

            const targetDate = new Date(today);
            targetDate.setDate(today.getDate() + diff);
            return targetDate;
        }

        // Fungsi format tanggal ke YYYY-MM-DD
        function formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        // Event ketika jadwal berubah
        jadwalSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const hari = selectedOption.getAttribute('data-hari');

            if (hari) {
                const dateObj = getDateByDay(hari);
                if (dateObj) {
                    tanggalInput.value = formatDate(dateObj);
                    tanggalInfo.textContent = `Tanggal otomatis: ${dateObj.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })}`;
                } else {
                    tanggalInput.value = '';
                    tanggalInfo.textContent = 'Hari tidak valid.';
                }
            } else {
                tanggalInput.value = '';
                tanggalInfo.textContent = 'Pilih jadwal terlebih dahulu.';
            }
        });

        // Trigger perubahan pertama kali jika ada pilihan default
        if (jadwalSelect.selectedIndex > 0) {
            jadwalSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush
@endsection