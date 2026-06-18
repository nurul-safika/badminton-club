<?php

namespace App\Http\Controllers;

use App\Models\Turnamen;
use Illuminate\Http\Request;

class TurnamenController extends Controller
{
    public function index()
    {
        $turnamens = Turnamen::all();
        return view('turnamen.index', compact('turnamens'));
    }

    public function show($id)
    {
        $turnamen = Turnamen::findOrFail($id);
        return view('turnamen.show', compact('turnamen'));
    }

    public function create()
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        return view('turnamen.create');
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $request->validate([
            'nama_turnamen' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'kategori' => 'required|in:Tunggal,Ganda,Beregu',
            'status' => 'required|in:Akan Datang,Berlangsung,Selesai',
        ]);

        Turnamen::create($request->all());
        return redirect()->route('turnamen.index')->with('success', 'Turnamen berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $turnamen = Turnamen::findOrFail($id);
        return view('turnamen.edit', compact('turnamen'));
    }

    public function update(Request $request, $id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $turnamen = Turnamen::findOrFail($id);
        $request->validate([
            'nama_turnamen' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'kategori' => 'required|in:Tunggal,Ganda,Beregu',
            'status' => 'required|in:Akan Datang,Berlangsung,Selesai',
        ]);

        $turnamen->update($request->all());
        return redirect()->route('turnamen.index')->with('success', 'Turnamen diperbarui.');
    }

    public function destroy($id)
    {
        if (!in_array(auth()->user()->role, ['admin', 'pelatih'])) {
            abort(403);
        }
        $turnamen = Turnamen::findOrFail($id);
        $turnamen->delete();
        return redirect()->route('turnamen.index')->with('success', 'Turnamen dihapus.');
    }
}