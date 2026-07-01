@extends('landing-pages.layout')

@section('content')
    @push('css')
        <style>
            .wisata-card {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .wisata-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 1rem 2rem rgba(0, 0, 0, .15);
            }

            /* Badge warna bronze */
            .bg-bronze {
                background-color: #cd7f32;
            }
        </style>
    @endpush

    <section id="top-wisata">
        <div class="container my-2">
            <h2 class="text-center fw-bold mb-4">
                Wisata Terfavorit
            </h2>

            <div class="row g-4">

                <!-- TOP 1 -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-0 h-100 wisata-card">
                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 fs-6">
                            🥇 Top 1
                        </span>

                        <img src="{{ asset('/storage') }}/{{ $wisataPopuler[0]->foto_wisata->first()->path }}"
                            class="card-img-top" alt="Gunung">

                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $wisataPopuler[0]->nama }}</h5>
                            {{-- <p class="card-text text-muted">
                                Keindahan sunrise dan lautan pasir yang memukau.
                            </p> --}}
                        </div>

                        <div class="card-footer bg-transparent border-0 text-end">
                            {{-- <a href="#" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a> --}}
                        </div>
                    </div>
                </div>

                <!-- TOP 2 -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-0 h-100 wisata-card">
                        <span class="badge bg-secondary position-absolute top-0 start-0 m-3 fs-6">
                            🥈 Top 2
                        </span>

                        <img src="{{ asset('/storage') }}/{{ $wisataPopuler[1]->foto_wisata->first()->path }}"
                            class="card-img-top" alt="Air Terjun">

                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $wisataPopuler[1]->nama }}</h5>
                            {{-- <p class="card-text text-muted">
                                Air terjun megah dengan panorama alam luar biasa.
                            </p> --}}
                        </div>

                        <div class="card-footer bg-transparent border-0 text-end">
                            {{-- <a href="#" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a> --}}
                        </div>
                    </div>
                </div>

                <!-- TOP 3 -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-0 h-100 wisata-card">
                        <span class="badge bg-bronze position-absolute top-0 start-0 m-3 fs-6">
                            🥉 Top 3
                        </span>

                        <img src="{{ asset('/storage') }}/{{ $wisataPopuler[2]->foto_wisata->first()->path }}"
                            class="card-img-top" alt="Pantai">

                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $wisataPopuler[2]->nama }}</h5>
                            {{-- <p class="card-text text-muted">
                                Surga bahari dengan laut jernih dan terumbu karang.
                            </p> --}}
                        </div>

                        <div class="card-footer bg-transparent border-0 text-end">
                            {{-- <a href="#" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a> --}}
                        </div>
                    </div>
                </div>

            </div>
        </div>


    </section>


    <section id="top-kuliner">
        <div class="container my-2">
            <h2 class="text-center fw-bold mb-4">
                Kuliner Terfavorit
            </h2>

            <div class="row g-4">

                <!-- TOP 1 -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-0 h-100 wisata-card">
                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 fs-6">
                            🥇 Top 1
                        </span>

                        <img src="{{ asset('/storage') }}/{{ $kulinerPopuler[0]->foto_wisata->first()->path }}"
                            class="card-img-top" alt="Gunung">

                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $kulinerPopuler[0]->nama }}</h5>
                            {{-- <p class="card-text text-muted">
                                Keindahan sunrise dan lautan pasir yang memukau.
                            </p> --}}
                        </div>

                        <div class="card-footer bg-transparent border-0 text-end">
                            {{-- <a href="#" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a> --}}
                        </div>
                    </div>
                </div>

                <!-- TOP 2 -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-0 h-100 wisata-card">
                        <span class="badge bg-secondary position-absolute top-0 start-0 m-3 fs-6">
                            🥈 Top 2
                        </span>

                        <img src="{{ asset('/storage') }}/{{ $kulinerPopuler[1]->foto_wisata->first()->path }}"
                            class="card-img-top" alt="Air Terjun">

                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $kulinerPopuler[1]->nama }}</h5>
                            {{-- <p class="card-text text-muted">
                                Air terjun megah dengan panorama alam luar biasa.
                            </p> --}}
                        </div>

                        <div class="card-footer bg-transparent border-0 text-end">
                            {{-- <a href="#" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a> --}}
                        </div>
                    </div>
                </div>

                <!-- TOP 3 -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-0 h-100 wisata-card">
                        <span class="badge bg-bronze position-absolute top-0 start-0 m-3 fs-6">
                            🥉 Top 3
                        </span>

                        <img src="{{ asset('/storage') }}/{{ $kulinerPopuler[2]->foto_wisata->first()->path }}"
                            class="card-img-top" alt="Pantai">

                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $kulinerPopuler[2]->nama }}</h5>
                            {{-- <p class="card-text text-muted">
                                Surga bahari dengan laut jernih dan terumbu karang.
                            </p> --}}
                        </div>

                        <div class="card-footer bg-transparent border-0 text-end">
                            {{-- <a href="#" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a> --}}
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <section id="top-oleh-oleh">
        <div class="container my-2">
            <h2 class="text-center fw-bold mb-4">
                Oleh-oleh Terfavorit
            </h2>

            <div class="row g-4">

                <!-- TOP 1 -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-0 h-100 wisata-card">
                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 fs-6">
                            🥇 Top 1
                        </span>

                        <img src="{{ asset('/storage') }}/{{ $olehOlehPopuler[0]->foto_wisata->first()->path }}"
                            class="card-img-top" alt="Gunung">

                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $olehOlehPopuler[0]->nama }}</h5>
                            {{-- <p class="card-text text-muted">
                                Keindahan sunrise dan lautan pasir yang memukau.
                            </p> --}}
                        </div>

                        <div class="card-footer bg-transparent border-0 text-end">
                            {{-- <a href="#" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a> --}}
                        </div>
                    </div>
                </div>

                <!-- TOP 2 -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-0 h-100 wisata-card">
                        <span class="badge bg-secondary position-absolute top-0 start-0 m-3 fs-6">
                            🥈 Top 2
                        </span>

                        <img src="{{ asset('/storage') }}/{{ $olehOlehPopuler[1]->foto_wisata->first()->path }}"
                            class="card-img-top" alt="Air Terjun">

                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $olehOlehPopuler[1]->nama }}</h5>
                            {{-- <p class="card-text text-muted">
                                Air terjun megah dengan panorama alam luar biasa.
                            </p> --}}
                        </div>

                        <div class="card-footer bg-transparent border-0 text-end">
                            {{-- <a href="#" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a> --}}
                        </div>
                    </div>
                </div>

                <!-- TOP 3 -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-0 h-100 wisata-card">
                        <span class="badge bg-bronze position-absolute top-0 start-0 m-3 fs-6">
                            🥉 Top 3
                        </span>

                        <img src="{{ asset('/storage') }}/{{ $olehOlehPopuler[2]->foto_wisata->first()->path }}"
                            class="card-img-top" alt="Pantai">

                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $olehOlehPopuler[2]->nama }}</h5>
                            {{-- <p class="card-text text-muted">
                                Surga bahari dengan laut jernih dan terumbu karang.
                            </p> --}}
                        </div>

                        <div class="card-footer bg-transparent border-0 text-end">
                            {{-- <a href="#" class="btn btn-outline-primary btn-sm">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a> --}}
                        </div>
                    </div>
                </div>

            </div>
        </div>


    </section>
@endsection
