@extends('admin-views.layout')

@section('content')
    @push('css')
        <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/47.3.0/ckeditor5.css" />
    @endpush

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    Edit Berita
                </div>

                <div class="card-body">
                    <form action="{{ url('/admin/berita/edit') }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        <input type="hidden" name="id" value="{{ $berita->id }}">

                        <label for="" class="form-label">Judul</label>
                        <input type="text" class="form-control mb-3" value="{{ $berita->judul }}" name="judul">

                        <label for="" class="form-label">Lokasi</label>
                        <input type="text" class="form-control mb-3" value="{{ $berita->lokasi }}" name="lokasi">


                        <label for="" class="form-label">Thumbnail</label>
                        <input type="file" class="form-control mb-3" name="file">


                        <label for="" class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control mb-3" id="editor" id="" cols="30" rows="10">{{ $berita->deskripsi }}</textarea>

                        <img src="{{ asset('/storage') }}/{{ $berita->thumbnail }}" class="w-100" alt="">


                        <button class="btn btn-sm btn-primary mt-3">Simpan</button>


                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        {{-- <script src="https://cdn.ckeditor.com/ckeditor5/47.3.0/ckeditor5.umd.js"></script> --}}
        <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>

        <script>
            ClassicEditor
                .create(document.querySelector('#editor'))
                .catch(error => {
                    console.error(error);
                });
        </script>
    @endpush
@endsection
