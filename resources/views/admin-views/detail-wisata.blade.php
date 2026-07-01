@extends('admin-views.layout')


@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card w-100">
                <div class="card-header">
                    <h2>Detail Wisata</h2>
                </div>
                <div class="card-body">
                    <label for="" class="form-label">Nama</label>
                    <input type="text" readonly value="{{ $wisata->nama }}" class="form-control">

                    <label for="" class="form-label mt-3">Lokasi</label>
                    <input type="text" readonly value="{{ $wisata->lokasi }}" class="form-control">

                    <label for="" class="form-label mt-3">Deskripsi</label>
                    <textarea class="form-control" readonly id="" cols="30" rows="10">{{ $wisata->deskripsi }}</textarea>

                    <label for="" class="form-label mt-3">Kategori</label>
                    <input type="text" readonly class="form-control" value="{{ $wisata->kategori }}">

                    <label for="" class="form-label mt-3">Latitude</label>
                    <input type="text" readonly class="form-control" value="{{ $wisata->latitude }}">

                    <label for="" class="form-label mt-3">Longitude</label>
                    <input type="text" readonly class="form-control" value="{{ $wisata->longitude }}">

                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-12">
            <div id="map" style="height: 50vh;"> </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-12">

            <!-- Komentar -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">


                    <a class="btn btn-sm btn-primary mb-3"
                        href="{{ url('/admin/data-wisata/komentar/generate') }}/{{ $wisata->id }}">Generate Komentar</a>

                    <h5 class="mb-4 fw-bold">💬 Komentar {{ $wisata->komentar->count() }}</h5>

                    @foreach ($wisata->komentar as $komentar)
                        <div class="d-flex mt-3">
                            <img src="{{ asset('/storage') }}/{{ $komentar->user->foto_profile }}"
                                class="rounded-circle me-4" width="50" height="50">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $komentar->user->username }}</strong>
                                        <span class="badge bg-primary ms-2">User</span>
                                    </div>
                                    <small class="text-muted">2 jam lalu</small>
                                </div>

                                <p class="mt-2 mb-2">
                                    {{ $komentar->komentar }}
                                </p>

                                <div class="d-flex gap-3">
                                    <button class="btn btn-sm btn-outline-primary">
                                        👍 Like (12)
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary">
                                        💬 Reply
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach


                    {{-- <div class="d-flex mt-3">
                            <img src="https://i.pravatar.cc/50?img=1" class="rounded-circle me-3" width="50"
                                height="50">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>Rahmat Hamdani</strong>
                                        <span class="badge bg-primary ms-2">User</span>
                                    </div>
                                    <small class="text-muted">2 jam lalu</small>
                                </div>

                                <p class="mt-2 mb-2">
                                    Desain aplikasinya sangat menarik dan mudah digunakan 👍
                                </p>

                                <div class="d-flex gap-3">
                                    <button class="btn btn-sm btn-outline-primary">
                                        👍 Like (12)
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary">
                                        💬 Reply
                                    </button>
                                </div>
                            </div>
                        </div> --}}
                </div>
            </div>

            <!-- Balasan komentar -->
            {{-- <div class="ms-5">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex">
                                <img src="https://i.pravatar.cc/40?img=5" class="rounded-circle me-3" width="40"
                                    height="40">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>Admin</strong>
                                            <span class="badge bg-danger ms-2">Admin</span>
                                        </div>
                                        <small class="text-muted">1 jam lalu</small>
                                    </div>

                                    <p class="mt-2 mb-0">
                                        Terima kasih atas feedback-nya 😊
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}

            <!-- Form Tambah Komentar -->
            {{-- <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Tulis Komentar</h6>
                        <textarea class="form-control mb-3" rows="3" placeholder="Tulis komentar..."></textarea>
                        <div class="text-end">
                            <button class="btn btn-primary px-4">
                                Kirim
                            </button>
                        </div>
                    </div>
                </div> --}}


        </div>
    </div>

    @push('scripts')
        <script>
            var map = L.map('map').setView([{{ $wisata->latitude }}, {{ $wisata->longitude }}], 13);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            L.marker([{{ $wisata->latitude }}, {{ $wisata->longitude }}]).addTo(map);
        </script>
    @endpush
@endsection
