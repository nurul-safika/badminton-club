<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::with('user')->get();
        return view('anggota.index', compact('anggotas'));
    }

    public function show($id)
    {
        $anggota = Anggota::with('user')->findOrFail($id);
        return view('anggota.show', compact('anggota'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telepon' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:Putra,Putri',
            'level' => 'nullable|string|max:50',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt('password'),
            'role' => 'anggota',
        ]);

        Anggota::create([
            'user_id' => $user->id,
            'telepon' => $request->telepon,
            'jenis_kelamin' => $request->jenis_kelamin,
            'level' => $request->level,
            'status' => $request->status,
            'pelatih_id' => null,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $anggota = Anggota::with('user')->findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $anggota = Anggota::findOrFail($id);
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $anggota->user_id,
            'telepon' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:Putra,Putri',
            'level' => 'nullable|string|max:50',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $anggota->user->update([
            'name' => $request->nama,
            'email' => $request->email,
        ]);

        $anggota->update([
            'telepon' => $request->telepon,
            'jenis_kelamin' => $request->jenis_kelamin,
            'level' => $request->level,
            'status' => $request->status,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota diperbarui.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $anggota = Anggota::findOrFail($id);
        $anggota->user->delete();
        $anggota->delete();
        return redirect()->route('anggota.index')->with('success', 'Anggota dihapus.');
    }
}