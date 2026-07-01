@extends('landing-pages.layout')

@section('content')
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

    <section id="wisata">
        <div class="container py-5">

            @isset($kategori)
                <h3 class="mb-4">Semua {{ $kategori }}</h3>
            @else
                <h3 class="mb-4">
                    Semua Wisata
                </h3>
            @endisset


            <!-- Grid cards -->
            <div class="row g-4">
                <div class="row mt-3">
                    <div class="col-lg-4">
                        <form action="{{ url('/wisata/search?') }}" method="GET">
                            <input type="text" name="search_query" placeholder="search...." class="form-control">
                        </form>
                    </div>
                </div>

                @foreach ($dataWisata as $item)
                    @php
                        $aktif = true;
                    @endphp
                    <!-- Card 1 -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-sm h-100">
                            <!-- Carousel (unique id) -->
                            <div id="carouselCard{{ $item->id }}" class="carousel slide card-img-carousel"
                                data-bs-ride="carousel">
                                <div class="carousel-inner">

                                    @foreach ($item->foto_wisata as $foto)
                                        <div class="carousel-item {{ $aktif ? 'active' : '' }}">
                                            <img src="{{ asset('storage') }}/{{ $foto->path }}" class="d-block w-100"
                                                alt="Gambar 1" />
                                        </div>
                                        @php
                                            $aktif = true;
                                        @endphp
                                    @endforeach

                                </div>
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselCard{{ $item->id }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselCard{{ $item->id }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                                <ol class="carousel-indicators position-absolute bottom-0 mb-2">
                                    <li data-bs-target="#carouselCard{{ $item->id }}" data-bs-slide-to="0"
                                        class="active">
                                    </li>
                                    <li data-bs-target="#carouselCard{{ $item->id }}" data-bs-slide-to="1"></li>
                                    <li data-bs-target="#carouselCard{{ $item->id }}" data-bs-slide-to="2"></li>
                                </ol>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title">{{ $item->nama }}</h5>
                                {{-- <p class="card-text">
                                    Deskripsi singkat tentang konten card. Bisa berisi ringkasan
                                    produk atau gallery.
                                </p> --}}
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge bg-primary">Foto: {{ $item->foto_wisata->count() }}</span>
                                        <span class="badge bg-secondary ms-1">{{ $item->kategori }}</span>
                                    </div>
                                    <div>
                                        <a href="{{ url('/detail') }}/{{ $item->id }}"
                                            class="btn btn-sm btn-outline-primary">Lihat</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
@endsection
