<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        return view('admin.fasilitas.index', [
            'facilities' => Facility::all()
        ]);
    }

    public function create()
    {
        return view('admin.fasilitas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_fasilitas' => 'required|min:3'
        ]);

        Facility::create([
            'nama_fasilitas' => $request->nama_fasilitas
        ]);

        return redirect()->route('fasilitas.index')
            ->with('success', 'Fasilitas berhasil ditambahkan');
    }

    public function edit(Facility $fasilita)
    {
        return view('admin.fasilitas.edit', compact('fasilita'));
    }

    public function update(Request $request, Facility $fasilita)
    {
        $request->validate([
            'nama_fasilitas' => 'required|min:3'
        ]);

        $fasilita->update([
            'nama_fasilitas' => $request->nama_fasilitas
        ]);

        return redirect()->route('fasilitas.index')
            ->with('success', 'Fasilitas berhasil diperbarui');
    }

    public function destroy(Facility $fasilita)
    {
        // CEK apakah fasilitas masih dipakai wisata
        if ($fasilita->wisatas()->count() > 0) {
            return redirect()->route('fasilitas.index')
                ->with('error', 'Fasilitas tidak bisa dihapus karena masih digunakan oleh data wisata.');
        }

        $fasilita->delete();

        return redirect()->route('fasilitas.index')
            ->with('success', 'Fasilitas berhasil dihapus');
    }
}
