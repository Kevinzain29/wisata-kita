@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold">🏨 Data Fasilitas</h4>
            <p class="text-muted mb-0">Daftar fasilitas yang tersedia pada wisata</p>
        </div>

        <a href="{{ route('fasilitas.create') }}"
           class="btn btn-primary">
            + Tambah Fasilitas
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Fasilitas</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($facilities as $f)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $f->nama_fasilitas }}</td>
                        <td class="text-center">
                            <a href="{{ route('fasilitas.edit', $f->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('fasilitas.destroy', $f->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Fasilitas masih digunakan oleh wisata, lanjut hapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            Data fasilitas belum tersedia
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
