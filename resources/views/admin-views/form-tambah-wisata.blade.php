@extends('admin-views.layout')

@section('content')
    <div class="card">
        <div class="card-header">

            @isset($kategori)
                <h2>Tambah {{ $kategori }}</h2>
            @else
                <h2>Tambah Wisata</h2>
            @endisset

        </div>

        <div class="card-body">
            <form action="{{ route('admin.tambah-wisata') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">

                    @isset($kategori)
                        <label for="exampleInputEmail1" class="form-label">Nama {{ $kategori }}</label>
                    @else
                        <label for="exampleInputEmail1" class="form-label">Nama Wisata</label>
                    @endisset

                    <input type="text" name="nama" value="{{ old('nama') }}"
                        class="form-control @error('nama')
                        is-invalid
                    @enderror"
                        id="exampleInputEmail1" aria-describedby="emailHelp">

                    @error('nama')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    @isset($kategori)
                        <label for="exampleInputEmail1" class="form-label">Lokasi {{ $kategori }}</label>
                    @else
                        <label for="exampleInputEmail1" class="form-label">Lokasi Wisata</label>
                    @endisset
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                        class="form-control @error('lokasi')
                        is-invalid
                    @enderror"
                        id="exampleInputEmail1" aria-describedby="emailHelp">

                    @error('lokasi')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" value="{{ old('deskripsi') }}"
                        class="form-control @error('deskripsi')
                        is-invalid
                    @enderror"
                        id="" cols="30" rows="10"></textarea>
                    @error('deskripsi')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select name="kategori"
                        class="form-control @error('kategori')
                        is-invalid
                    @enderror"
                        id="kategori">
                        <option>Pilih</option>
                        <option value="Transportasi">Transportasi</option>
                        <option value="Akomodasi">Akomodasi</option>
                        <option value="Kuliner">Kuliner</option>
                        <option value="Wisata">Wisata</option>
                        <option value="Kesehatan">Kesehatan</option>
                        <option value="Sarana Umum">Sarana Umum</option>
                        <option value="Oleh-Oleh">Oleh-Oleh</option>
                        <option value="Rumah Ibadah">Rumah Ibadah</option>
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Latitude</label>
                    <input type="text" name="latitude" value="{{ old('latitude') }}"
                        class="form-control @error('latitude')
                        is-invalid
                    @enderror"
                        id="exampleInputPassword1">
                    @error('latitude')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Longitude</label>
                    <input type="text" name="longitude" value="{{ old('longitude') }}"
                        class="form-control @error('longitude')
                        is-invalid
                    @enderror"
                        id="exampleInputPassword1">
                    @error('longitude')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Link Google Map</label>
                    <input type="text" name="link_google_map" value="{{ old('link_google_map') }}"
                        class="form-control @error('link_google_map')
                        is-invalid
                    @enderror"
                        id="exampleInputPassword1">
                    @error('link_google_map')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Foto</label>
                    <input type="file" multiple name="foto[]" value="{{ old('foto') }}"
                        class="form-control @error('foto')
                        is-invalid
                    @enderror"
                        id="exampleInputPassword1">
                    @error('foto')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
@endsection
