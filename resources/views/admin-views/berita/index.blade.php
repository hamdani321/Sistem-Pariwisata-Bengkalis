@extends('admin-views.layout')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    Data Berita
                </div>
                <div class="card-body">

                    <a href="{{ url('/admin/berita/tambah') }}" class="btn btn-sm btn-info">Tambah Berita</a>

                    @if (session('message'))
                        <div class="alert alert-success mt-3">
                            {{ session('message') }}
                        </div>
                    @endif

                    @if (session('failed'))
                        <div class="alert alert-danger mt-3">
                            {{ session('failed') }}
                        </div>
                    @endif

                    {{ $dataTable->table() }}
                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        {{ $dataTable->scripts() }}
    @endpush
@endsection
