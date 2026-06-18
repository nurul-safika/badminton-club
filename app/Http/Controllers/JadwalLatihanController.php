<?php

namespace App\Http\Controllers;

use App\Models\JadwalLatihan;
use App\Models\Pelatih;
use Illuminate\Http\Request;

class JadwalLatihanController extends Controller
{
    public function index()
    {
        $jadwals = JadwalLatihan::with('pelatih.user')->get();
        return view('jadwal.index', compact('jadwals'));
    }

    public function show($id)
    {
        $jadwal = JadwalLatihan::with('pelatih.user')->findOrFail($id);
        return view('jadwal.show', compact('jadwal'));
    }

    public function create()
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $pelatihs = Pelatih::with('user')->get();
        return view('jadwal.create', compact('pelatihs'));
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $request->validate([
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'pelatih_id' => 'required|exists:pelatihs,id',
            'lokasi' => 'required',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        JadwalLatihan::create($request->all());
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $jadwal = JadwalLatihan::findOrFail($id);
        $pelatihs = Pelatih::with('user')->get();
        return view('jadwal.edit', compact('jadwal', 'pelatihs'));
    }

    public function update(Request $request, $id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $jadwal = JadwalLatihan::findOrFail($id);
        $request->validate([
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'pelatih_id' => 'required|exists:pelatihs,id',
            'lokasi' => 'required',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $jadwal->update($request->all());
        return redirect()->route('jadwal.index')->with('success', 'Jadwal diperbarui.');
    }

    public function destroy($id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $jadwal = JadwalLatihan::findOrFail($id);
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal dihapus.');
    }
}