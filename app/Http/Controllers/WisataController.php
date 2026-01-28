<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use App\Models\Category;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WisataController extends Controller
{
    // =====================
    // PUBLIK
    // =====================

    /**
     * Menampilkan wisata untuk publik dalam bentuk card
     */
    public function publicIndex()
    {
        $wisatas = Wisata::all();
        return view('public.index', compact('wisatas'));
    }

    // =====================
    // ADMIN
    // =====================

    /**
     * Dashboard admin (list wisata)
     */
    public function index()
    {
        $wisatas = Wisata::all();
        return view('admin.wisata.index', compact('wisatas'));
    }

    public function create()
    {
        return view('admin.wisata.create', [
            'categories' => Category::all(),
            'facilities' => Facility::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|min:3|max:100',
            'deskripsi' => 'required|min:10',
            'lokasi' => 'required|min:3',
            'category_id' => 'required|exists:categories,id',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->except('facilities');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('wisata', 'public');
        }

        $wisata = Wisata::create($data);

        // SIMPAN RELASI MANY TO MANY
        if ($request->facilities) {
            $wisata->facilities()->attach($request->facilities);
        }

        return redirect()->route('wisata.index')
        ->with('success', 'Wisata berhasil ditambahkan');
    }

    public function edit(Wisata $wisatum)
    {
        return view('admin.wisata.edit', [
            'wisatum' => $wisatum,
            'categories' => Category::all(),
            'facilities' => Facility::all()
        ]);
    }

    public function update(Request $request, Wisata $wisatum)
    {
        $request->validate([
            'nama' => 'required|min:3|max:100',
            'deskripsi' => 'required|min:10',
            'lokasi' => 'required|min:3',
            'category_id' => 'required|exists:categories,id',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->except('facilities');

        if ($request->hasFile('gambar')) {
            if ($wisatum->gambar) {
                Storage::disk('public')->delete($wisatum->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('wisata', 'public');
        }

        $wisatum->update($data);

        // SYNC FACILITY
        $wisatum->facilities()->sync($request->facilities ?? []);

        // Setelah mengedit
        return redirect()->route('wisata.index')
        ->with('success', 'Wisata berhasil diperbarui');
    }

    public function destroy(Wisata $wisatum)
    {
        $wisatum->delete();
        return redirect()->route('wisata.index')
        ->with('success', 'Wisata berhasil dihapus');
    }
}

