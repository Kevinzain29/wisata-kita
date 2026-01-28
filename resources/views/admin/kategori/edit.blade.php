@extends('layouts.app')

@section('content')
<div class="container">

    <div class="mb-3">
        <h4 class="fw-bold">✏️ Edit Kategori</h4>
        <p class="text-muted">Perbarui nama kategori wisata</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form method="POST" action="{{ route('kategori.update', $kategori->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text"
                           name="nama_kategori"
                           value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                           class="form-control @error('nama_kategori') is-invalid @enderror"
                           placeholder="Nama kategori">

                    @error('nama_kategori')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('kategori.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
