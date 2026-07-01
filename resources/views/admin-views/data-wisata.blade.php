@extends('admin-views.layout')

@section('content')
    <div class="row">
        <div class="card w-100">
            <div class="card-header">

                @isset($kategori)
                    <h2>Data {{ $kategori }}</h2>
                @else
                    <h2>Data Wisata</h2>
                @endisset
                {{-- <h2>Data Wisata</h2> --}}
            </div>
            <div class="card-body">

                @isset($kategori)
                    <a class="btn btn-sm btn-info mb-2"
                        href="{{ url('/admin/wisata/generate-all-komentar') }}/{{ $kategori }}">Export
                        Komentar</a>
                @else
                    <a class="btn btn-sm btn-info mb-2" href="{{ url('/admin/wisata/generate-all-komentar') }}">Export
                        Komentar</a>
                @endisset

                @isset($kategori)
                    <a href="{{ route('admin-form-tambah-wisata') }}/{{ $kategori }}"
                        class="btn btn-sm btn-primary mb-2">Tambah
                        {{ $kategori }}</a>
                @else
                    <a href="{{ route('admin-form-tambah-wisata') }}" class="btn btn-sm btn-primary mb-2">Tambah Wisata</a>
                @endisset
                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                @if (session('failed'))
                    <div class="alert alert-success">
                        {{ session('failed') }}
                    </div>
                @endif


                <table class="table table-bordered table-hovered">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @php
                            $nomor = 1;
                        @endphp

                        @foreach ($dataWisata as $wisata)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $wisata->nama }}</td>
                                <td>{{ $wisata->lokasi }}</td>
                                <td>{{ $wisata->kategori }}</td>
                                <td>

                                    <a href="{{ url('/admin/data-wisata/edit') }}/{{ $wisata->id }}"
                                        class="btn btn-sm btn-success">Edit</a>
                                    <a href="{{ url('/admin/data-wisata/detail') }}/{{ $wisata->id }}"
                                        class="btn btn-sm btn-info">Detail</a>

                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modal-hapus{{ $wisata->id }}">
                                        Hapus
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="modal-hapus{{ $wisata->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h3 class="modal-title fs-5" id="exampleModalLabel">Konfirmasi Hapus!
                                                    </h3>

                                                </div>
                                                <div class="modal-body">
                                                    <p class="fw-bold">Apakah Anda Yakin ingin menghapus
                                                        <strong>{{ $wisata->nama }}</strong>?
                                                    </p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-sm btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <a class="btn btn-primary btn-sm"
                                                        href="{{ url('/admin/data-wisata/hapus') }}/{{ $wisata->id }}">Hapus</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <a href="{{ url('/admin/data-wisata/hapus') }}/{{ $wisata->id }}"
                                        class="btn btn-sm btn-danger">Hapus</a> --}}

                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
