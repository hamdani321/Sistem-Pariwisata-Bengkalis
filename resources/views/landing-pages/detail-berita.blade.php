@extends('landing-pages.layout')

@section('content')
    @push('css')
        <style>
            .news-content p {
                line-height: 1.8;
                font-size: 1.05rem;
            }

            .share-btn a {
                width: 40px;
                height: 40px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
            }
        </style>
    @endpush


    <div class="container my-5">

        <div class="row">

            <!-- Konten Berita -->
            <div class="col-lg-8">

                <!-- Judul -->
                <h1 class="fw-bold mb-3">
                    {{ $berita->judul }}
                </h1>

                <!-- Meta -->
                <div class="text-muted mb-3">
                    <i class="bi bi-calendar-event"></i>
                    {{ Carbon\Carbon::parse($berita->created_at)->locale('id')->diffForHumans() }}
                    &nbsp; | &nbsp;
                    <i class="bi bi-person"></i> Admin
                    &nbsp; | &nbsp;
                    <i class="bi bi-tags"></i> UMKM
                </div>
                {{-- <div class="text-muted mb-3">
                    <i class="bi bi-calendar-event"></i> {{ Carbon\Carbon::parse($berita->created_at)->format('d-m-Y H:i') }}
                    &nbsp; | &nbsp;
                    <i class="bi bi-person"></i> Admin
                    &nbsp; | &nbsp;
                    <i class="bi bi-tags"></i> UMKM
                </div> --}}

                <!-- Thumbnail -->
                <img src="{{ asset('/storage') }}/{{ $berita->thumbnail }}" class="img-fluid rounded mb-4" alt="Berita">

                <!-- Konten -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body news-content">

                        {!! $berita->deskripsi !!}
                        {{-- <p>
                            Digitalisasi telah membawa perubahan besar bagi pelaku UMKM.
                            Dengan memanfaatkan platform digital dan media sosial,
                            pelaku usaha mampu menjangkau pasar yang lebih luas.
                        </p>

                        <p>
                            Pemerintah dan berbagai pihak juga terus mendorong
                            transformasi digital melalui pelatihan dan pendampingan
                            agar UMKM dapat bersaing secara nasional maupun global.
                        </p>

                        <p>
                            Ke depan, digitalisasi diharapkan menjadi kunci utama
                            pertumbuhan ekonomi sektor UMKM.
                        </p> --}}
                    </div>
                </div>

                <!-- Share -->
                <div class="d-flex align-items-center mb-5 share-btn">
                    <span class="me-3 fw-bold">Bagikan:</span>
                    <a href="#" class="bg-primary text-white me-2">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" class="bg-info text-white me-2">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                    <a href="#" class="bg-success text-white">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>

                <!-- Berita Terkait -->
                <h4 class="fw-bold mb-3">📰 Berita Terkait</h4>
                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <img src="https://via.placeholder.com/400x200" class="card-img-top">
                            <div class="card-body">
                                <h6 class="fw-bold">
                                    Pelatihan Digital Marketing untuk UMKM
                                </h6>
                                <small class="text-muted">01 Januari 2026</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <img src="https://via.placeholder.com/400x200" class="card-img-top">
                            <div class="card-body">
                                <h6 class="fw-bold">
                                    Strategi UMKM Bertahan di Era Digital
                                </h6>
                                <small class="text-muted">30 Desember 2025</small>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Sidebar -->
            {{-- <div class="col-lg-4">

                <!-- Berita Populer -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3"> Berita Populer</h5>

                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <a href="#" class="text-decoration-none fw-semibold text-dark">
                                    UMKM Go Digital Tembus Pasar Internasional
                                </a>
                                <br>
                                <small class="text-muted">29 Desember 2025</small>
                            </li>
                            <li class="mb-3">
                                <a href="#" class="text-decoration-none fw-semibold text-dark">
                                    Tips Branding UMKM Agar Lebih Dikenal
                                </a>
                                <br>
                                <small class="text-muted">28 Desember 2025</small>
                            </li>
                            <li>
                                <a href="#" class="text-decoration-none fw-semibold text-dark">
                                    Peluang Bisnis UMKM Tahun 2026
                                </a>
                                <br>
                                <small class="text-muted">27 Desember 2025</small>
                            </li>
                        </ul>
                    </div>
                </div>

            </div> --}}

        </div>

    </div>
@endsection
