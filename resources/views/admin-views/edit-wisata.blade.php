@extends('admin-views.layout')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card w-100">
                <div class="card-header">
                    <h2>Detail Wisata</h2>
                </div>
                <div class="card-body">
                    <form action="{{ url('/admin/data-wisata/edit') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="wisata_id" value="{{ $wisata->id }}">

                        <label for="" class="form-label">Nama</label>
                        <input type="text" name="nama" value="{{ $wisata->nama }}" class="form-control">

                        <label for="" class="form-label mt-3">Lokasi</label>
                        <input type="text" name="lokasi" value="{{ $wisata->lokasi }}" class="form-control">

                        <label for="" class="form-label mt-3">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" id="" cols="30" rows="10">{{ $wisata->deskripsi }}</textarea>

                        <label for="" class="form-label mt-3">Kategori</label>
                        <select name="kategori"
                            class="form-control @error('kategori')
                        is-invalid
                    @enderror"
                            id="kategori">
                            <option>Pilih</option>
                            <option value="Transportasi" @selected($wisata->kategori == 'Transportasi')>Transportasi</option>
                            <option value="Akomodasi" @selected($wisata->kategori == 'Akomodasi')>Akomodasi</option>
                            <option value="Kuliner" @selected($wisata->kategori == 'Kuliner')>Kuliner</option>
                            <option value="Wisata" @selected($wisata->kategori == 'Wisata')>Wisata</option>
                            <option value="Kesehatan" @selected($wisata->kategori == 'Kesehatan')>Kesehatan</option>
                            <option value="Sarana Umum" @selected($wisata->kategori == 'Sarana Umum')>Sarana Umum</option>
                            <option value="Oleh-Oleh" @selected($wisata->kategori == 'Oleh-Oleh')>Oleh-Oleh</option>
                            <option value="Rumah Ibadah" @selected($wisata->kategori == 'Rumah Ibadah')>Rumah Ibadah</option>
                        </select>
                        {{-- <input type="text" name="kategori" class="form-control" value="{{ $wisata->kategori }}"> --}}


                        <label for="" class="form-label mt-3">Lokasi</label>
                        <input type="file" name="foto" class="form-control">

                        <img class="w-100 h-50 mt-3" src="{{ asset('/storage') }}/{{ $wisata->foto_wisata->first()->path }}"
                            alt="">

                        <label for="" class="form-label mt-3">Latitude</label>
                        <input type="text" name="latitude" class="form-control" value="{{ $wisata->latitude }}">

                        <label for="" class="form-label mt-3">Longitude</label>
                        <input type="text" name="longitude" class="form-control" value="{{ $wisata->longitude }}">

                        <label for="" class="form-label mt-3">Link Google Map</label>
                        <input type="text" name="link_google_map" class="form-control"
                            value="{{ $wisata->link_google_map }}">

                        <button class="btn btn-sm btn-info mt-3">Simpan</button>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
