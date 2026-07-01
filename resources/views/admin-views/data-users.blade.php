@extends('admin-views.layout')

@section('content')
    <div class="row">
        <div class="card w-100">
            <div class="card-body">

                <h2>Data Users</h2>
                {{ $dataTable->table() }}

            </div>
        </div>
    </div>

    @push('scripts')
        {{ $dataTable->scripts() }}
    @endpush
@endsection
