<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Pelatih;
use App\Models\JadwalLatihan;
use App\Models\Turnamen;
use App\Models\Absensi;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;
        $data = [];

        if ($role == 'admin') {
            // ========== STATISTIK ADMIN ==========
            $totalAnggota = Anggota::count();
            $pelatihAktif = Pelatih::where('status', 'Aktif')->count();

            // Total sesi latihan bulan ini (dari jadwal aktif)
            $sesiLatihanBulanIni = JadwalLatihan::where('status', 'Aktif')
                ->whereMonth('created_at', now()->month)
                ->count();

            // Rata-rata kehadiran bulan ini
            $totalAbsensi = Absensi::whereMonth('tanggal', now()->month)->count();
            $totalHadir = Absensi::whereMonth('tanggal', now()->month)
                ->where('status_kehadiran', 'Hadir')
                ->count();
            $rataKehadiran = $totalAbsensi > 0 ? round($totalHadir / $totalAbsensi * 100) : 0;

            // ========== GRAFIK KEHADIRAN 6 MINGGU TERAKHIR ==========
            $chartKehadiran = $this->getKehadiranPerMinggu(6);

            // ========== GRAFIK PERTUMBUHAN ANGGOTA (6 BULAN TERAKHIR) ==========
            $chartPertumbuhan = $this->getPertumbuhanAnggota(6);

            // ========== JADWAL MENDATANG (5 TERDEKAT) ==========
            $jadwalMendatang = JadwalLatihan::with('pelatih.user')
                ->where('status', 'Aktif')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // ========== ANGGOTA TERBARU (5 TERAKHIR) ==========
            $anggotaTerbaru = Anggota::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // ========== TURNAMEN MENDATANG (2 TERDEKAT) ==========
            $turnamenMendatang = Turnamen::where('status', 'Akan Datang')
                ->orderBy('tanggal_mulai', 'asc')
                ->limit(2)
                ->get();

            // ========== JUMLAH HADIR BULAN INI (UNTUK DETAIL) ==========
            $hadirBulanIni = Absensi::whereMonth('tanggal', now()->month)
                ->where('status_kehadiran', 'Hadir')
                ->count();

            // Kirim semua data ke view
            $data = compact(
                'totalAnggota',
                'pelatihAktif',
                'sesiLatihanBulanIni',
                'rataKehadiran',
                'chartKehadiran',
                'chartPertumbuhan',
                'jadwalMendatang',
                'anggotaTerbaru',
                'turnamenMendatang',
                'hadirBulanIni'
            );

        } elseif ($role == 'pelatih') {
            // ========== STATISTIK PELATIH ==========
            $totalSesiMingguIni = JadwalLatihan::where('status', 'Aktif')
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count();

            $totalAnggota = Anggota::count();

            $totalAbsensi = Absensi::whereMonth('tanggal', now()->month)->count();
            $totalHadir = Absensi::whereMonth('tanggal', now()->month)
                ->where('status_kehadiran', 'Hadir')
                ->count();
            $rataKehadiran = $totalAbsensi > 0 ? round($totalHadir / $totalAbsensi * 100) : 0;

            $jadwalMingguIni = JadwalLatihan::with('pelatih.user')
                ->where('status', 'Aktif')
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->orderBy('hari', 'asc')
                ->get();

            // Top 5 anggota dengan kehadiran tertinggi
            $topAnggota = Anggota::with('user')
                ->withCount(['absensis as total_hadir' => function($q) {
                    $q->where('status_kehadiran', 'Hadir');
                }])
                ->withCount(['absensis as total_semua' => function($q) {
                    $q->whereIn('status_kehadiran', ['Hadir', 'Izin', 'Sakit', 'Alpha']);
                }])
                ->having('total_semua', '>', 0)
                ->orderByRaw('(total_hadir / total_semua) DESC')
                ->limit(5)
                ->get()
                ->map(function($item) {
                    $item->persentase = round(($item->total_hadir / $item->total_semua) * 100);
                    return $item;
                });

            $data = compact(
                'totalSesiMingguIni',
                'totalAnggota',
                'rataKehadiran',
                'jadwalMingguIni',
                'topAnggota'
            );

        } elseif ($role == 'anggota') {
            // ========== DATA ANGGOTA ==========
            $user = Auth::user();
            $anggota = $user->anggota;

            // Default values
            $kehadiranBulanIni = 0;
            $totalAbsensiBulanIni = 0;
            $persentaseKehadiran = 0;
            $sesiTersisa = 0;
            $prestasiDiraih = 0;
            $jadwalMingguIni = collect();
            $riwayatAbsensi = collect();
            $prestasiTerbaru = collect();

            if ($anggota) {
                // Kehadiran bulan ini
                $kehadiranBulanIni = Absensi::where('anggota_id', $anggota->id)
                    ->whereMonth('tanggal', now()->month)
                    ->where('status_kehadiran', 'Hadir')
                    ->count();

                $totalAbsensiBulanIni = Absensi::where('anggota_id', $anggota->id)
                    ->whereMonth('tanggal', now()->month)
                    ->count();

                $persentaseKehadiran = $totalAbsensiBulanIni > 0 
                    ? round(($kehadiranBulanIni / $totalAbsensiBulanIni) * 100) 
                    : 0;

                // Sesi tersisa minggu ini
                $startOfWeek = now()->startOfWeek();
                $endOfWeek = now()->endOfWeek();
                $sesiTersisa = JadwalLatihan::where('status', 'Aktif')
                    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->where('hari', '>=', now()->format('l'))
                    ->count();

                $prestasiDiraih = Prestasi::where('anggota_id', $anggota->id)->count();

                $jadwalMingguIni = JadwalLatihan::with('pelatih.user')
                    ->where('status', 'Aktif')
                    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->orderBy('hari', 'asc')
                    ->get();

                $riwayatAbsensi = Absensi::with('jadwalLatihan')
                    ->where('anggota_id', $anggota->id)
                    ->orderBy('tanggal', 'desc')
                    ->limit(5)
                    ->get();

                $prestasiTerbaru = Prestasi::where('anggota_id', $anggota->id)
                    ->orderBy('tanggal', 'desc')
                    ->limit(3)
                    ->get();
            }

            $data = compact(
                'anggota',
                'persentaseKehadiran',
                'kehadiranBulanIni',
                'totalAbsensiBulanIni',
                'sesiTersisa',
                'prestasiDiraih',
                'jadwalMingguIni',
                'riwayatAbsensi',
                'prestasiTerbaru'
            );
        }

        return view('dashboard.' . $role, $data);
    }

    // ==================== METHOD BANTUAN ====================

    /**
     * Data kehadiran per minggu (untuk grafik admin)
     */
    private function getKehadiranPerMinggu($jumlahMinggu)
    {
        $labels = [];
        $data = [];
        for ($i = $jumlahMinggu - 1; $i >= 0; $i--) {
            $start = now()->subWeeks($i)->startOfWeek();
            $end = now()->subWeeks($i)->endOfWeek();
            $labels[] = 'Mg ' . ($jumlahMinggu - $i);
            $count = Absensi::whereBetween('tanggal', [$start, $end])
                ->where('status_kehadiran', 'Hadir')
                ->count();
            $data[] = $count;
        }
        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Data pertumbuhan anggota per bulan (untuk grafik admin)
     */
    private function getPertumbuhanAnggota($jumlahBulan)
    {
        $labels = [];
        $data = [];
        for ($i = $jumlahBulan - 1; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $labels[] = $bulan->format('M');
            $count = Anggota::whereMonth('created_at', $bulan->month)
                ->whereYear('created_at', $bulan->year)
                ->count();
            $data[] = $count;
        }
        return ['labels' => $labels, 'data' => $data];
    }
}