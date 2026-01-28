@extends('layouts.app')

@section('content')
<div class="container">

    <div class="mb-4">
        <h4 class="fw-bold">➕ Tambah Fasilitas</h4>
        <p class="text-muted">Masukkan fasilitas baru yang tersedia di wisata</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form method="POST" action="{{ route('fasilitas.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Fasilitas</label>
                    <input type="text"
                           name="nama_fasilitas"
                           value="{{ old('nama_fasilitas') }}"
                           class="form-control @error('nama_fasilitas') is-invalid @enderror"
                           placeholder="Contoh: Parkir, Mushola, Toilet">

                    @error('nama_fasilitas')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('fasilitas.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
