<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\JadwalLatihan;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with(['anggota.user', 'jadwalLatihan.pelatih.user'])->get();
        return view('absensi.index', compact('absensis'));
    }

    public function show($id)
    {
        $absensi = Absensi::with(['anggota.user', 'jadwalLatihan'])->findOrFail($id);
        return view('absensi.show', compact('absensi'));
    }

    public function create()
    {
        // Admin dan Pelatih boleh input absensi
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403, 'Anda tidak memiliki izin untuk input absensi.');
        }
        $anggotas = Anggota::with('user')->get();
        $jadwals = JadwalLatihan::all();
        return view('absensi.create', compact('anggotas', 'jadwals'));
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'jadwal_latihan_id' => 'required|exists:jadwal_latihans,id',
            'tanggal' => 'required|date',
            'status_kehadiran' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'keterangan' => 'nullable',
        ]);

        // Cek duplikat
        $exists = Absensi::where('anggota_id', $request->anggota_id)
                        ->where('jadwal_latihan_id', $request->jadwal_latihan_id)
                        ->where('tanggal', $request->tanggal)
                        ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Absensi untuk anggota ini pada tanggal dan jadwal tersebut sudah ada.');
        }

        Absensi::create($request->all());
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $absensi = Absensi::findOrFail($id);
        $anggotas = Anggota::with('user')->get();
        $jadwals = JadwalLatihan::all();
        return view('absensi.edit', compact('absensi', 'anggotas', 'jadwals'));
    }

    public function update(Request $request, $id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $absensi = Absensi::findOrFail($id);
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'jadwal_latihan_id' => 'required|exists:jadwal_latihans,id',
            'tanggal' => 'required|date',
            'status_kehadiran' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'keterangan' => 'nullable',
        ]);

        $absensi->update($request->all());
        return redirect()->route('absensi.index')->with('success', 'Absensi diperbarui.');
    }

    public function destroy($id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();
        return redirect()->route('absensi.index')->with('success', 'Absensi dihapus.');
    }

    public function myAttendance()
    {
        // Pastikan hanya anggota yang bisa mengakses
        if (auth()->user()->role !== 'anggota') {
            abort(403, 'Halaman ini hanya untuk anggota.');
        }

        $anggota = auth()->user()->anggota;

        if (!$anggota) {
            return redirect()->route('dashboard')->with('error', 'Data anggota tidak ditemukan.');
        }

        // Ambil semua absensi anggota ini
        $absensis = Absensi::with('jadwalLatihan')
            ->where('anggota_id', $anggota->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        // Statistik
        $totalSesi = $absensis->count();
        $totalHadir = $absensis->where('status_kehadiran', 'Hadir')->count();
        $totalAbsen = $absensis->whereIn('status_kehadiran', ['Izin', 'Sakit', 'Alpha'])->count();
        $persentase = $totalSesi > 0 ? round(($totalHadir / $totalSesi) * 100) : 0;

        return view('absensi.member', compact(
            'absensis',
            'totalSesi',
            'totalHadir',
            'totalAbsen',
            'persentase'
        ));
    }
}