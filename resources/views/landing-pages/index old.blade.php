@extends('landing-pages.layout')

@section('content')
    <section class="hero-video d-flex align-items-center justify-content-center">

        <!-- Background Video -->
        <video autoplay muted loop playsinline>
            <source src="{{ asset('/assets/videos/video1.mp4') }}" type="video/mp4">
            Browser Anda tidak mendukung video HTML5.
        </video>

        <!-- Overlay -->
        <div class="overlay"></div>

        <!-- Text Content -->

        <div class="content px-4" data-aos="fade-up" data-aos-delay="100">
            <h1 class="display-3 fw-bold mb-3 text-white fade-up delay-1">
                Selamat Datang di<br>Kabupaten Bengkalis
            </h1>

            <p class="lead mb-4 text-white fade-up delay-2">
                Temukan keindahan alam, budaya, dan destinasi wisata terbaik yang menanti Anda.
            </p>

            <a href="{{ url('/wisata') }}" class="btn btn-lg btn-warning px-4 py-2 shadow-lg text-white fade-up delay-3">
                Jelajahi Wisata
            </a>
        </div>




        {{-- <div class="content px-4">
            <h1 class="display-3 fw-bold mb-3 text-white">
                Selamat Datang di<br>Kabupaten Bengkalis
            </h1>
            <p class="lead mb-4 text-white">
                Temukan keindahan alam, budaya, dan destinasi wisata terbaik yang menanti Anda.
            </p>
            <a href="{{ url('/wisata') }}" class="btn btn-lg btn-warning px-4 py-2 shadow-lg text-white">
                Jelajahi Wisata
            </a>
        </div> --}}

    </section>


    <section id="moto-pelayanan">

        <div class="row">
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
                        <p>Disparbudpora menjunjung komitmen untuk bertindak sesuai dengan nilai-nilai kejujuran, keadilan,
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
                        <p>Disparbudpora menekankan keterbukaan serta keakuntabilitasan dalam memberikan informasi yang
                            akurat kepada masyarakat.</p>
                    </div>
                </div>


                <div class="col-md-12 animate-fade" style="animation-delay: .6s;">
                    <div class="value-card h-100">
                        <div class="big-letter">H</div>
                        <h4 class="mt-2 fw-bold">HUMANIS</h4>
                        <p>Pendekatan Humanis dalam melayani masyarakat di Bidang Pariwisata, Kebudayaan, Kepemudaan dan
                            Olahraga.</p>
                    </div>
                </div>

                <div class="col-md-12 animate-fade" style="animation-delay: .6s;">
                    <div class="value-card h-100">

                        <p>Demi menjaga dan meningkatkan dalam pelayanan kepada masyarakat, silahkan mengisi formulir survei
                            kepuasan masyarakat yang ada di bawah ini.
                            <a href="https://sisukma.bengkaliskab.go.id/survei/Mzc2">Survei Kepuasan Masyarakat</a>
                        </p>
                    </div>
                </div>

    </section>


    <section id="visi-misi">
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
    </section>


    {{-- @yield('content2') --}}

    {{-- <section id="struktur-organisasi">


        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <h2 class="text-center mb-4">Struktur Organisasi</h2>

            <div id="cardCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">


                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <img src="https://picsum.photos/500/300?random=1" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h5 class="card-title">Card 1</h5>
                                        <p class="card-text">Ini card pertama dalam slider Bootstrap 5.</p>
                                        <a href="#" class="btn btn-secondary">Lihat Detail</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <img src="https://picsum.photos/500/300?random=2" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h5 class="card-title">Card 2</h5>
                                        <p class="card-text">Card kedua dalam satu slide.</p>
                                        <a href="#" class="btn btn-secondary">Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <img src="https://picsum.photos/500/300?random=3" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h5 class="card-title">Card 3</h5>
                                        <p class="card-text">Card ketiga melengkapi slide pertama.</p>
                                        <a href="#" class="btn btn-secondary">Coba Sekarang</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="carousel-item">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <img src="https://picsum.photos/500/300?random=4" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h5 class="card-title">Card 4</h5>
                                        <p class="card-text">Card pertama di slide kedua.</p>
                                        <a href="#" class="btn btn-secondary">Detail</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <img src="https://picsum.photos/500/300?random=5" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h5 class="card-title">Card 5</h5>
                                        <p class="card-text">Card kedua di slide kedua.</p>
                                        <a href="#" class="btn btn-secondary">Lihat</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <img src="https://picsum.photos/500/300?random=6" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h5 class="card-title">Card 6</h5>
                                        <p class="card-text">Card ketiga di slide kedua.</p>
                                        <a href="#" class="btn btn-secondary">Cek Sekarang</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


                <button class="carousel-control-prev" type="button" data-bs-target="#cardCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#cardCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>



    </section>
     --}}
@endsection
