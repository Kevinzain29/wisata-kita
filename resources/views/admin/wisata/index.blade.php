@extends('layouts.app')

@section('content')
<div class="container">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">📊 Data Wisata</h3>

        <a href="{{ url('/admin/wisata/create') }}" class="btn btn-success">
            ➕ Tambah Wisata
        </a>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th>Nama Wisata</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Fasilitas</th>
                            <th class="text-center" width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($wisatas as $w)
                        <tr>
                            <td class="fw-semibold">{{ $w->nama }}</td>
                            <td>{{ $w->lokasi }}</td>

                            <!-- KATEGORI -->
                            <td>
                                <span class="badge bg-primary">
                                    {{ $w->category->nama_kategori ?? '-' }}
                                </span>
                            </td>

                            <!-- FASILITAS -->
                            <td>
                                @if($w->facilities->count())
                                    @foreach($w->facilities as $f)
                                        <span class="badge bg-info text-dark mb-1">
                                            {{ $f->nama_fasilitas }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <!-- AKSI -->
                            <td class="text-center">
                                <a href="{{ url('/admin/wisata/'.$w->id.'/edit') }}"
                                   class="btn btn-warning btn-sm">
                                    ✏️
                                </a>

                                <form action="{{ url('/admin/wisata/'.$w->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus wisata ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada data wisata
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection
