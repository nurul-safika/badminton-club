<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasis = Prestasi::with('anggota.user')->get();
        return view('prestasi.index', compact('prestasis'));
    }

    public function show($id)
    {
        $prestasi = Prestasi::with('anggota.user')->findOrFail($id);
        return view('prestasi.show', compact('prestasi'));
    }

    public function create()
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $anggotas = Anggota::with('user')->get();
        return view('prestasi.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'nama_prestasi' => 'required',
            'tingkat' => 'required|in:Lokal,Nasional,Internasional',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable',
        ]);

        Prestasi::create($request->all());
        return redirect()->route('prestasi.index')->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $prestasi = Prestasi::findOrFail($id);
        $anggotas = Anggota::with('user')->get();
        return view('prestasi.edit', compact('prestasi', 'anggotas'));
    }

    public function update(Request $request, $id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $prestasi = Prestasi::findOrFail($id);
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'nama_prestasi' => 'required',
            'tingkat' => 'required|in:Lokal,Nasional,Internasional',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable',
        ]);

        $prestasi->update($request->all());
        return redirect()->route('prestasi.index')->with('success', 'Prestasi diperbarui.');
    }

    public function destroy($id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $prestasi = Prestasi::findOrFail($id);
        $prestasi->delete();
        return redirect()->route('prestasi.index')->with('success', 'Prestasi dihapus.');
    }
}