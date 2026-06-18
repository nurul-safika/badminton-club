<?php

namespace App\Http\Controllers;

use App\Models\Pelatih;
use App\Models\User;
use App\Models\Anggota;
use App\Models\JadwalLatihan; // <-- huruf L besar
use Illuminate\Http\Request;

class PelatihController extends Controller
{
    public function index()
    {
        $pelatihs = Pelatih::with(['user', 'anggotas'])->get();
        return view('pelatih.index', compact('pelatihs'));
    }

    public function show($id)
    {
        $pelatih = Pelatih::with(['user', 'anggotas.user'])->findOrFail($id);
        $anggotaTersedia = Anggota::whereNull('pelatih_id')->with('user')->get();
        return view('pelatih.show', compact('pelatih', 'anggotaTersedia'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        return view('pelatih.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'spesialisasi' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt('password'),
            'role' => 'pelatih',
        ]);

        Pelatih::create([
            'user_id' => $user->id,
            'spesialisasi' => $request->spesialisasi,
            'telepon' => $request->telepon,
            'status' => $request->status,
        ]);

        return redirect()->route('pelatih.index')->with('success', 'Pelatih berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $pelatih = Pelatih::with('user')->findOrFail($id);
        return view('pelatih.edit', compact('pelatih'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $pelatih = Pelatih::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $pelatih->user_id,
            'spesialisasi' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $pelatih->user->update([
            'name' => $request->nama,
            'email' => $request->email,
        ]);

        $pelatih->update([
            'spesialisasi' => $request->spesialisasi,
            'telepon' => $request->telepon,
            'status' => $request->status,
        ]);

        return redirect()->route('pelatih.index')->with('success', 'Pelatih diperbarui.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $pelatih = Pelatih::findOrFail($id);

        // Lepaskan anggota binaan
        Anggota::where('pelatih_id', $pelatih->id)->update(['pelatih_id' => null]);
        // Hapus jadwal latihan
        $pelatih->jadwalLatihans()->delete();
        // Hapus user (cascade ke pelatih)
        $pelatih->user->delete();

        return redirect()->route('pelatih.index')->with('success', 'Pelatih dihapus, anggota binaan tetap tersimpan.');
    }

    public function assignAnggota(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
        ]);

        $pelatih = Pelatih::findOrFail($id);
        $anggota = Anggota::findOrFail($request->anggota_id);

        if ($anggota->pelatih_id) {
            return back()->with('error', 'Anggota sudah memiliki pelatih.');
        }

        $anggota->pelatih_id = $pelatih->id;
        $anggota->save();

        return redirect()->route('pelatih.show', $pelatih->id)
            ->with('success', 'Anggota berhasil ditambahkan ke binaan.');
    }

    public function removeAnggota($pelatihId, $anggotaId)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $pelatih = Pelatih::findOrFail($pelatihId);
        $anggota = Anggota::where('pelatih_id', $pelatihId)->findOrFail($anggotaId);

        $anggota->pelatih_id = null;
        $anggota->save();

        return redirect()->route('pelatih.show', $pelatih->id)
            ->with('success', 'Anggota berhasil dihapus dari binaan.');
    }
}