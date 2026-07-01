@extends('landing-pages.index')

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


            /* .berita-card {
                                                                                                                                                                                                                                                                                                                                transition: all 0.3s ease;
                                                                                                                                                                                                                                                                                                                                border-radius: 12px;
                                                                                                                                                                                                                                                                                                                                overflow: hidden;
                                                                                                                                                                                                                                                                                                                            }

                                                                                                                                                                                                                                                                                                                            .berita-card img {
                                                                                                                                                                                                                                                                                                                                height: 220px;
                                                                                                                                                                                                                                                                                                                                object-fit: cover;
                                                                                                                                                                                                                                                                                                                            }

                                                                                                                                                                                                                                                                                                                            .berita-card:hover {
                                                                                                                                                                                                                                                                                                                                transform: translateY(-8px);
                                                                                                                                                                                                                                                                                                                                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
                                                                                                                                                                                                                                                                                                                            }

                                                                                                                                                                                                                                                                                                                            .berita-card .card-title {
                                                                                                                                                                                                                                                                                                                                line-height: 1.4;
                                                                                                                                                                                                                                                                                                                            } */
        </style>

        {{-- <style>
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
        </style> --}}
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
        <div class="content px-4">
            <h1 class="display-3 fw-bold mb-3 text-white">
                Selamat Datang di<br>Kabupaten Bengkalis
            </h1>
            <p class="lead mb-4 text-white">
                Temukan keindahan alam, budaya, dan destinasi wisata terbaik yang menanti Anda.
            </p>
            <a href="{{ url('/wisata') }}" class="btn btn-lg btn-warning px-4 py-2 shadow-lg text-white">
                Jelajahi Wisata
            </a>
        </div>

    </section>

    {{-- <section id="visi-misi">
        <div class="container py-5">
            <div class="text-center mb-5 fade-in" style="animation-delay:0.1s;">
                <h2 class="section-title">Visi & Misi</h2>
                <p class="text-muted">Menjadi pedoman arah dalam pembangunan dan pelayanan organisasi.</p>
            </div>

            <!-- VISI -->
            <div class="row justify-content-center mb-5 fade-in" style="animation-delay:0.3s;">
                <div class="col-md-10">
                    <div class="visi-box text-center">
                        <h4 class="fw-bold text-primary mb-3">VISI</h4>
                        <p class="lead mb-0">TERWUJUDNYA KABUPATEN BENGKALIS YANG BERMARWAH MAJU DAN SEJAHTERA SERTA
                            UNGGUL DI
                            INDONESIA</p>
                    </div>
                </div>
            </div>

            <!-- MISI -->
            <div class="row justify-content-center fade-in" style="animation-delay:0.5s;">
                <div class="col-md-10">
                    <h4 class="fw-bold text-primary mb-3 text-center">MISI</h4>

                    <div class="misi-item">1. Mewujudkan pengelolaan keuangan daerah, Potensi Sumber Daya Alam dan Sumber
                        Daya Manusia Yang
                        Efektif
                        dalam Memasukan Perekonomian yang Berdaya Saing.</div>
                    <div class="misi-item">2. Mewujudkan Reformasi Birokrasi serta Penguatan Nilai-Nilai Agama dan Budaya
                        Melayu Menuju Tata
                        Kelola Pemerintahan Yang Baik dan Masyarakat yang Berkarakter.</div>
                    <div class="misi-item">3. Mewujudkan Penyediaan Infrastruktur yang Berkualitas dan Mengembangkan
                        Potensi Wilayah Perbatasan
                        untuk Kesejahteraan Rakyat.</div>
                </div>
            </div>
        </div>
    </section> --}}


    <section id="moto-pelayanan">

        <div class="row mb-5">
            <div class="col-sm-4">

            </div>
            <div class="col-sm-4">
                <img src="{{ asset('/assets/img/kepala-dinas.png') }}" class="w-100 h-100" alt="">
                <h3 class="m-0 text-center">Edi Sakura, S.Pd, M.Pd</h3>
                <h5 class="m-0 text-center">Kepala Dinas Pariwisata, Kebudayaan, Kepemudaan dan Olahraga Kabupaten Bengkalis
                </h5>
            </div>

            <div class="col-sm-4">

            </div>

        </div>


        <div class="row">
            <div class="container py-5">
                <div class="text-center mb-5 fade-in" style="animation-delay:0.1s;">
                    <h2 class="section-title">Visi & Misi</h2>
                    <p class="text-muted">Menjadi pedoman arah dalam pembangunan dan pelayanan organisasi.</p>
                </div>

                <!-- VISI -->
                <div class="row justify-content-center mb-5 fade-in" style="animation-delay:0.3s;">
                    <div class="col-md-10">
                        <div class="visi-box text-center">
                            <h4 class="fw-bold text-primary mb-3">VISI</h4>
                            <p class="lead mb-0">TERWUJUDNYA KABUPATEN BENGKALIS YANG BERMARWAH MAJU DAN SEJAHTERA SERTA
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
                                                    {{ Carbon\Carbon::parse($item->created_at)->format('d-m-Y H:i') }}</span>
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



                            <!-- Item 2 -->
                            {{-- <div class="carousel-item">
                                <div class="d-flex justify-content-center">
                                    <div class="card berita-card">
                                        <img src="{{ asset('/assets/img/berita 2.jpeg') }}" class="card-img-top">
                                        <div class="card-body text-center">
                                            <span class="badge bg-success mb-2">Kab. Bengkalis, 6 Februari 2023</span>
                                            <h5 class="fw-bold mt-2">
                                                Festival Lampu Colok
                                            </h5>
                                            <p class="text-muted small">
                                                Festival Pemasangan Lampu Colok dilkasanakan pada setiap 27 Ramadhan atau
                                                dalam Istlah Melayu disebut Malam 7 Likou. Setiap jalan, halaman rumah
                                                ibadah dan halamn rumah warga akan dipenuhi lampu colok selama 3 malam.
                                                Ribuan masyarakat tumpah ruah ke jalan untuk menyaksikan Lampu Colok ini
                                                disetiap desa/kampung dan kota di Pukau Bengkalis. Likou adalah hitungan
                                                hari ganjil yang dimulai dari bilangan 20 sampai ke 30 dalam masyarakat
                                                Melayu Lama. Banyak Pengunjung berdatangan dari luar daerah untuk
                                                menyaksikan kemeriahan Lampu Colok ini.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                            <!-- Item 3 -->
                            {{-- <div class="carousel-item">
                                <div class="d-flex justify-content-center">
                                    <div class="card berita-card">
                                        <img src="{{ asset('/assets/img/berita 3.jpeg') }}" class="card-img-top">
                                        <div class="card-body text-center">
                                            <span class="badge bg-warning text-dark mb-2">Kecamatan Mandau Duri, 6 Februari
                                                2023</span>
                                            <h5 class="fw-bold mt-2">
                                                Julang Bermasa
                                            </h5>
                                            <p class="text-muted small">
                                                Kegiatan Julang Bermasa ini merupakan salah satu upaya Pemerintah Kabupaten
                                                Bengkalis melestarikan dan mengekalkan kearifan lokal terutama adat dan
                                                budaya adalah sangat penting untuk menangkal pengaruh budaya asing. Acara
                                                Julang Bermasa ini menjadi event Pariwisata Tahunan Kabupaten Bengkalis yang
                                                dilaksanakan pada Bulan Desember yang mana sebelum nya Acara ini bernama
                                                Timang-Timang Mandau. Acara Julang Bermasa ini bertujuan untuk mengangkat
                                                budaya di Kecamatan Mandau dengan berbagai penampilan pergelaran seni
                                                budaya, perlombaan permainan tradisional seperti seperti lomba egrang,
                                                tarompa panjang tingkat SMP, Lomba Memasak Ubi, dan malam acara puncak yang
                                                diisi dengan penampilan seni budaya dari berbagai suku sebagai cerminan
                                                keragaman budaya, diantaranya mulai dari lagu Melayu, Minang, seni kompang
                                                dari Mandau Berseri, reog Ponorogo dari IKJR Kecamatan Mandau. Kemudian
                                                tarian Putri Tujuh dari Suku Sakai di Kecamatan Mandau, tarian tradisional
                                                Rafa’i dari Suku Aceh di Mandau, Pertunjukan Lukah Gilo.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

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


        {{-- <div class="container my-5">
            <div class="row g-4">

                <!-- Card Berita -->
                <div class="col-md-4">
                    <div class="card berita-card h-100 border-0 shadow-sm">
                        <div class="position-relative">
                            <img src="https://picsum.photos/600/400" class="card-img-top" alt="Berita">
                            <span class="badge bg-primary position-absolute top-0 start-0 m-3">
                                Kampus
                            </span>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title fw-bold">
                                Penerimaan Mahasiswa Baru Tahun 2026 Resmi Dibuka
                            </h5>

                            <p class="card-text text-muted small">
                                Informasi lengkap terkait jalur masuk, jadwal, dan persyaratan pendaftaran mahasiswa baru.
                            </p>
                        </div>

                        <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-calendar-event"></i> 29 Des 2025
                            </small>
                            <a href="#" class="btn btn-sm btn-outline-primary">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div> --}}


    </section>

    {{-- <section id="slider" class="slider section dark-background">

        <div class="container" data-aos="fade-up" data-aos-delay="100">


            <div class="swiper init-swiper">

                <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "centeredSlides": true,
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              }
            }
          </script>

                <div class="swiper-wrapper">

                    <div class="swiper-slide" style="background-image: url('/assets/img/post-slide-1.jpg');">
                        <div class="content">
                            <h2><a href="single-post.html">Wisata 1</a></h2>
                            <p>Wisata 1 terbaik</p>
                        </div>
                    </div>

                    <div class="swiper-slide" style="background-image: url('/assets/img/post-slide-2.jpg');">
                        <div class="content">
                            <h2><a href="single-post.html">Wisata 2</a></h2>
                            <p>Wisata 2 terbaik</p>
                        </div>
                    </div>

                    <div class="swiper-slide" style="background-image: url('/assets/img/post-slide-3.jpg');">
                        <div class="content">
                            <h2><a href="single-post.html">Wisata 3</a></h2>
                            <p>Wisata 3 terbaik</p>
                        </div>
                    </div>

                    <div class="swiper-slide" style="background-image: url('/assets/img/post-slide-4.jpg');">
                        <div class="content">
                            <h2><a href="single-post.html">Wisata 4</a></h2>
                            <p>Wisata 4 terbaik</p>
                        </div>
                    </div>
                </div>

                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>

                <div class="swiper-pagination"></div>
            </div>

        </div>

    </section> --}}
@endsection
