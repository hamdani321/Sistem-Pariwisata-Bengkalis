@extends('landing-pages.layout')

@section('content')
    <section id="kategori">
        <div class="container py-5">
            <h3 class="text-center fw-bold mb-5">Kategori</h3>

            <div class="row g-4">

                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="{{ url('/wisata/transportasi') }}">
                        <div class="custom-card">
                            <img src="{{ asset('/assets/img/transportasi.jpg') }}" alt="Person 1">
                            <h5>Transportasi</h5>
                            {{-- <p>UI/UX Designer</p> --}}
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="{{ url('/wisata/akomodasi') }}">
                        <div class="custom-card">
                            <img src="{{ asset('/assets/img/akomodasi.png') }}" alt="Person 2">
                            <h5>Akomodasi</h5>
                            {{-- <p>Frontend Developer</p> --}}
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="{{ url('/wisata/kuliner') }}">
                        <div class="custom-card">
                            <img src="{{ asset('/assets/img/kuliner.png') }}" alt="Person 3">
                            <h5>Kuliner</h5>
                            {{-- <p>Backend Engineer</p> --}}
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="{{ url('/wisata/wisata') }}">
                        <div class="custom-card">
                            <img src="{{ asset('/assets/img/destinasi.png') }}" alt="Person 4">
                            <h5>Wisata</h5>
                            {{-- <p>Project Manager</p> --}}
                        </div>
                    </a>
                </div>
            </div>

            <div class="row g-4 mt-1">
                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="{{ url('/wisata/kesehatan') }}">
                        <div class="custom-card">
                            <img src="{{ asset('/assets/img/kesehatan.jpg') }}" alt="Person 1">
                            <h5>Kesehatan</h5>
                            {{-- <p>UI/UX Designer</p> --}}
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="custom-card" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <img src="{{ asset('/assets/img/fasilitas-umum.jpg') }}" alt="Person 2">
                        <h5>Sarana Umum</h5>
                        {{-- <p>Frontend Developer</p> --}}
                    </div>


                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    {{-- <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1> --}}
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body m-0 p-0">

                                    <a href="{{ url('/wisata/search') }}?search_query=SPBU">
                                        <div class="card shadow-sm">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item list-card d-flex align-items-center">
                                                    {{-- <i class="bi bi-person-circle fs-4 me-3 text-primary"></i> --}}
                                                    <div>
                                                        <strong>SPBU</strong><br>
                                                        <small class="text-muted">User premium</small>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </a>

                                    <a href="{{ url('/wisata/search') }}?search_query=ATM">
                                        <div class="card shadow-sm">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item list-card d-flex align-items-center">
                                                    {{-- <i class="bi bi-person-circle fs-4 me-3 text-primary"></i> --}}
                                                    <div>
                                                        <strong>ATM</strong><br>
                                                        <small class="text-muted">User premium</small>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </a>
                                    {{-- @foreach ($saranaUmum as $row)
                                        <a href="{{ url('/detail') }}/{{ $row->id }}">
                                            <div class="card shadow-sm">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item list-card d-flex align-items-center">
                                                        <i class="bi bi-person-circle fs-4 me-3 text-primary"></i>
                                                        <div>
                                                            <strong>{{ $row->nama }}</strong><br>
                                                            <small class="text-muted">User premium</small>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </a>
                                    @endforeach --}}

                                </div>
                                <div class="modal-footer">

                                    {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary">Save changes</button>
                                 --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="{{ url('/wisata/oleh-oleh') }}">
                        <div class="custom-card">
                            <img src="{{ asset('/assets/img/oleh-oleh.png') }}" alt="Person 3">
                            <h5>Oleh-Oleh</h5>
                            {{-- <p>Backend Engineer</p> --}}
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="{{ url('/wisata/rumah-ibadah') }}">
                        <div class="custom-card">
                            <img src="{{ asset('/assets/img/rumah-ibadah.jpg') }}" alt="Person 4">
                            <h5>Rumah Ibadah</h5>
                            {{-- <p>Project Manager</p> --}}
                        </div>
                    </a>
                </div>
            </div>
        </div>


    </section>
@endsection
