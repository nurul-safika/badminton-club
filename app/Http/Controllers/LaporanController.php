<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Pelatih;
use App\Models\JadwalLatihan;
use App\Models\Turnamen;
use App\Models\Absensi;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        // ===== STATISTIK UMUM =====
        $totalSesiLatihan = JadwalLatihan::where('status', 'Aktif')->count();
        $totalAnggota = Anggota::count();
        $anggotaAktif = Anggota::where('status', 'Aktif')->count();

        // Rata-rata kehadiran (6 bulan terakhir)
        $totalAbsensi = Absensi::whereMonth('tanggal', now()->month)->count();
        $totalHadir = Absensi::whereMonth('tanggal', now()->month)
            ->where('status_kehadiran', 'Hadir')
            ->count();
        $rataKehadiran = $totalAbsensi > 0 ? round($totalHadir / $totalAbsensi * 100) : 0;

        // Prestasi tahun ini
        $prestasiTahunIni = Prestasi::whereYear('tanggal', now()->year)->count();

        // ===== DATA GRAFIK KEHADIRAN BULANAN (6 bulan) =====
        $bulanLabels = [];
        $hadirData = [];
        $absenData = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $bulanLabels[] = $bulan->format('M');

            $hadir = Absensi::whereMonth('tanggal', $bulan->month)
                ->whereYear('tanggal', $bulan->year)
                ->where('status_kehadiran', 'Hadir')
                ->count();

            $absen = Absensi::whereMonth('tanggal', $bulan->month)
                ->whereYear('tanggal', $bulan->year)
                ->whereIn('status_kehadiran', ['Izin', 'Sakit', 'Alpha'])
                ->count();

            $hadirData[] = $hadir;
            $absenData[] = $absen;
        }

        $chartKehadiran = [
            'labels' => $bulanLabels,
            'hadir' => $hadirData,
            'absen' => $absenData,
        ];

        // ===== DATA PERTUMBUHAN ANGGOTA (6 bulan) =====
        $anggotaLabels = [];
        $anggotaData = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $anggotaLabels[] = $bulan->format('M');
            $count = Anggota::whereMonth('created_at', $bulan->month)
                ->whereYear('created_at', $bulan->year)
                ->count();
            $anggotaData[] = $count;
        }

        $chartAnggota = [
            'labels' => $anggotaLabels,
            'data' => $anggotaData,
        ];

        // ===== REKAPITULASI PER KATEGORI (Level Anggota) =====
        $kategori = [];
        $levels = ['Pemula', 'Menengah', 'Lanjutan'];
        foreach ($levels as $level) {
            $total = Anggota::where('level', $level)->count();
            $hadir = Absensi::whereHas('anggota', function($q) use ($level) {
                $q->where('level', $level);
            })->where('status_kehadiran', 'Hadir')->count();
            $absen = Absensi::whereHas('anggota', function($q) use ($level) {
                $q->where('level', $level);
            })->whereIn('status_kehadiran', ['Izin', 'Sakit', 'Alpha'])->count();
            $persentase = ($total + $absen) > 0 ? round($hadir / ($total + $absen) * 100) : 0;

            $kategori[] = [
                'nama' => $level,
                'total' => $total,
                'hadir' => $hadir,
                'absen' => $absen,
                'persentase' => $persentase,
            ];
        }

        // ===== ANGGOTA DENGAN KEHADIRAN TERBAIK (Top 5) =====
        $topAnggota = Anggota::withCount(['absensis as total_absensi' => function($q) {
            $q->where('status_kehadiran', 'Hadir');
        }])->withCount(['absensis as total_all' => function($q) {
            $q->whereIn('status_kehadiran', ['Hadir', 'Izin', 'Sakit', 'Alpha']);
        }])->having('total_all', '>', 0)
        ->orderByRaw('(total_absensi / total_all) DESC')
        ->limit(5)
        ->get()
        ->map(function($item) {
            $item->persentase = round(($item->total_absensi / $item->total_all) * 100);
            return $item;
        });

        return view('laporan.index', compact(
            'totalSesiLatihan',
            'totalAnggota',
            'anggotaAktif',
            'rataKehadiran',
            'prestasiTahunIni',
            'chartKehadiran',
            'chartAnggota',
            'kategori',
            'topAnggota'
        ));
    }
}