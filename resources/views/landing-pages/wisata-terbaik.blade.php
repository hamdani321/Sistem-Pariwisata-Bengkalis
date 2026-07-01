@extends('landing-pages.layout')

@section('content')
    @push('css')
        <style>
            .news-list-card {
                background: #f8f9fa;
                border: 2px solid #ced4da;
                border-radius: 14px;
                overflow: hidden;
                margin: auto;
                max-width: 700px;
                transition: all 0.3s ease;
            }

            .news-list-card:hover {
                background: #ffffff;
                box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, .1);
            }

            .news-thumb {
                height: 120px;
                object-fit: cover;
            }
        </style>

        <style>
            .berita-card {
                width: 100%;
                max-width: 700px;
                border-radius: 14px;
                overflow: hidden;
                border: none;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
                transition: transform 0.3s ease;
            }

            .berita-card img {
                height: 320px;
                object-fit: cover;
            }

            .carousel-item {
                padding: 20px 0;
            }
        </style>

        {{-- Animasi Selamat datang --}}
        <style>
            /* Semua elemen di dalam .stagger disiapkan dulu */
            .stagger>* {
                opacity: 0;
                transform: translateY(40px);
                animation: fadeUp 0.8s ease-out forwards;
            }

            /* Delay per urutan elemen */
            .stagger>*:nth-child(1) {
                animation-delay: 0.2s;
            }

            .stagger>*:nth-child(2) {
                animation-delay: 0.6s;
            }

            .stagger>*:nth-child(3) {
                animation-delay: 1s;
            }

            /* Keyframe animasi */
            @keyframes fadeUp {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        </style>

        <style>
            .wisata-card {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .wisata-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 1rem 2rem rgba(0, 0, 0, .15);
            }

            .bg-bronze {
                background-color: #cd7f32;
            }
        </style>
    @endpush

    {{-- Carousel --}}

    <section class="hero-video d-flex align-items-center justify-content-center">

        <!-- Background Video -->
        <video autoplay muted loop playsinline>
            <source src="{{ asset('/assets/videos/video1.mp4') }}" type="video/mp4">
            Browser Anda tidak mendukung video HTML5.
        </video>

        <!-- Overlay -->
        <div class="overlay"></div>

        <!-- Text Content -->
        <div class="content px-4 stagger">
            <h1 class="display-3 fw-bold mb-3 text-white">
                Selamat Datang di<br>Kabupaten Bengkalis
            </h1>

            <p class="lead mb-4 text-white">
                Temukan keindahan alam, budaya, dan destinasi wisata terbaik yang menanti Anda.
            </p>

            {{-- <a href="{{ url('/wisata') }}" class="btn btn-lg btn-warning px-4 py-2 shadow-lg text-white">
                Jelajahi Wisata
            </a> --}}
        </div>



    </section>

    <section id="moto-pelayanan">

        <div class="row mb-5">
            <div class="col-sm-4">

            </div>
            <div class="col-sm-4">
                <img src="{{ asset('/assets/img/kepala-dinas.png') }}" class="w-100 h-100" alt="">
                <h3 class="m-0 text-center text-dark">Edi Sakura, S.Pd, M.Pd</h3>
                <h5 class="m-0 text-center text-dark">Kepala Dinas Pariwisata, Kebudayaan, Kepemudaan dan Olahraga Kabupaten
                    Bengkalis
                </h5>
            </div>

            <div class="col-sm-4">

            </div>

        </div>


        <div class="row">
            <div class="container py-5">
                <div class="text-center mb-5 fade-in" style="animation-delay:0.1s;">
                    <h2 class="section-title">Visi & Misi</h2>
                    <p class="fw-bold text-dark">Menjadi pedoman arah dalam pembangunan dan pelayanan organisasi.</p>
                </div>

                <!-- VISI -->
                <div class="row justify-content-center mb-5 fade-in" style="animation-delay:0.3s;">
                    <div class="col-md-10">
                        <div class="visi-box text-center">
                            <h4 class="fw-bold text-primary mb-3">VISI</h4>
                            <p class="lead mb-0 fw-bold">TERWUJUDNYA KABUPATEN BENGKALIS YANG BERMARWAH MAJU DAN SEJAHTERA
                                SERTA
                                UNGGUL DI
                                INDONESIA</p>
                        </div>
                    </div>
                </div>

                <!-- MISI -->
                <div class="row justify-content-center fade-in" style="animation-delay:0.5s;">
                    <div class="col-md-10">
                        <h4 class="fw-bold text-primary mb-3 text-center">MISI</h4>

                        <div class="misi-item">1. Mewujudkan pengelolaan keuangan daerah, Potensi Sumber Daya Alam dan
                            Sumber
                            Daya Manusia Yang
                            Efektif
                            dalam Memasukan Perekonomian yang Berdaya Saing.</div>
                        <div class="misi-item">2. Mewujudkan Reformasi Birokrasi serta Penguatan Nilai-Nilai Agama dan
                            Budaya
                            Melayu Menuju Tata
                            Kelola Pemerintahan Yang Baik dan Masyarakat yang Berkarakter.</div>
                        <div class="misi-item">3. Mewujudkan Penyediaan Infrastruktur yang Berkualitas dan Mengembangkan
                            Potensi Wilayah Perbatasan
                            untuk Kesejahteraan Rakyat.</div>
                    </div>
                </div>
            </div>
        </div>


        <div class="container">
            <div class="row">
                <div class="container py-5 mt-4" data-aos="fade-up" data-aos-delay="100">>
                    <div class="text-center mb-5 animate-fade" style="animation-delay: .1s;">
                        <h1 class="section-title">MOTO PELAYANAN</h1>
                        <h3 class="section-title">INDAH</h3>
                        <p class="fs-5 text-secondary">INTEGRITAS • NYAMAN • DEDIKASI • AKUNTABILITAS • HUMANIS</p>
                    </div>

                    <div class="row g-4">

                        <div class="col-md-6 animate-fade" style="animation-delay: .2s;">
                            <div class="value-card h-100">
                                <div class="big-letter">I</div>
                                <h4 class="mt-2 fw-bold">INTEGRITAS</h4>
                                <p>Disparbudpora menjunjung komitmen untuk bertindak sesuai dengan nilai-nilai kejujuran,
                                    keadilan,
                                    dan tanggung jawab terhadap pekerjaan untuk melayani masyarakat.</p>
                            </div>
                        </div>


                        <div class="col-md-6 animate-fade" style="animation-delay: .3s;">
                            <div class="value-card h-100">
                                <div class="big-letter">N</div>
                                <h4 class="mt-2 fw-bold">NYAMAN</h4>
                                <p>Disparbudpora menekankan rasa aman, tentram, dan damai dalam melayani masyarakat.</p>
                            </div>
                        </div>


                        <div class="col-md-6 animate-fade" style="animation-delay: .4s;">
                            <div class="value-card h-100">
                                <div class="big-letter">D</div>
                                <h4 class="mt-2 fw-bold">DEDIKASI</h4>
                                <p>Pengabdian untuk melaksanakan Asta Cita Nasional dan Visi Misi Kabupaten Bengkalis yang
                                    Bermarwah, Maju, dan Sejahtera Serta Unggul di Indonesia.</p>
                            </div>
                        </div>


                        <div class="col-md-6 animate-fade" style="animation-delay: .5s;">
                            <div class="value-card h-100">
                                <div class="big-letter">A</div>
                                <h4 class="mt-2 fw-bold">AKUNTABILITAS</h4>
                                <p>Disparbudpora menekankan keterbukaan serta keakuntabilitasan dalam memberikan informasi
                                    yang
                                    akurat kepada masyarakat.</p>
                            </div>
                        </div>


                        <div class="col-md-12 animate-fade" style="animation-delay: .6s;">
                            <div class="value-card h-100">
                                <div class="big-letter">H</div>
                                <h4 class="mt-2 fw-bold">HUMANIS</h4>
                                <p>Pendekatan Humanis dalam melayani masyarakat di Bidang Pariwisata, Kebudayaan, Kepemudaan
                                    dan
                                    Olahraga.</p>
                            </div>
                        </div>

                        <div class="col-md-12 animate-fade" style="animation-delay: .6s;">
                            <div class="value-card h-100">

                                <p>Demi menjaga dan meningkatkan dalam pelayanan kepada masyarakat, silahkan mengisi
                                    formulir
                                    survei
                                    kepuasan masyarakat yang ada di bawah ini.
                                    <a href="https://sisukma.bengkaliskab.go.id/survei/Mzc2">Survei Kepuasan Masyarakat</a>
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </section>

    <section id="berita">

        <div class="container my-5">
            <h3 class="text-center">Berita</h3>
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div id="beritaCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">

                        <!-- Indicators -->
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#beritaCarousel" data-bs-slide-to="0"
                                class="active"></button>
                            <button type="button" data-bs-target="#beritaCarousel" data-bs-slide-to="1"></button>
                            <button type="button" data-bs-target="#beritaCarousel" data-bs-slide-to="2"></button>
                        </div>

                        <!-- Carousel Content -->
                        <div class="carousel-inner">

                            @foreach ($berita as $item)
                                <!-- Item 1 -->
                                <div class="carousel-item active">
                                    <div class="d-flex justify-content-center">
                                        <div class="card berita-card">
                                            <img src="{{ asset('storage') }}/{{ $item->thumbnail }}" class="card-img-top">
                                            <div class="card-body text-center">
                                                <span class="badge bg-primary mb-2">{{ $item->lokasi }},
                                                    {{ Carbon\Carbon::parse($item->created_at)->locale('id')->diffForHumans() }}</span>
                                                {{-- <span class="badge bg-primary mb-2">{{ $item->lokasi }},
                                                    {{ Carbon\Carbon::parse($item->created_at)->format('d-m-Y H:i') }}</span> --}}
                                                <a href="{{ url('/berita') }}/{{ $item->slug }}">
                                                    <h5 class="fw-bold mt-2">
                                                        {{ $item->judul }}
                                                    </h5>
                                                </a>
                                                <p class="text-muted small">
                                                    {!! $item->deskripsi !!}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <!-- Controls -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#beritaCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#beritaCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </section>
@endsection
