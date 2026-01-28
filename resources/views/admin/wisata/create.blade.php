@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h4 class="fw-bold mb-4">➕ Tambah Wisata</h4>

            <form method="POST"
                  action="{{ url('/admin/wisata') }}"
                  enctype="multipart/form-data">
            @csrf

            <!-- NAMA -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Wisata</label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama') }}"
                       class="form-control @error('nama') is-invalid @enderror">

                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- DESKRIPSI -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          rows="4">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- LOKASI -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Lokasi</label>
                <input type="text"
                       name="lokasi"
                       value="{{ old('lokasi') }}"
                       class="form-control @error('lokasi') is-invalid @enderror">

                @error('lokasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- KATEGORI -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- FASILITAS -->
            <div class="mb-3">
                <label class="form-label fw-semibold d-block">Fasilitas</label>

                <div class="border rounded p-3">
                    @foreach($facilities as $f)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="facilities[]"
                                   value="{{ $f->id }}"
                                   {{ in_array($f->id, old('facilities', [])) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                {{ $f->nama_fasilitas }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- GAMBAR -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Gambar Wisata</label>
                <input type="file"
                       name="gambar"
                       class="form-control @error('gambar') is-invalid @enderror">

                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- BUTTON -->
            <div class="d-flex gap-2">
                <button class="btn btn-success">
                    💾 Simpan
                </button>

                <a href="/admin" class="btn btn-secondary">
                    ↩️ Batal
                </a>
            </div>

            </form>

        </div>
    </div>

</div>
@endsection
