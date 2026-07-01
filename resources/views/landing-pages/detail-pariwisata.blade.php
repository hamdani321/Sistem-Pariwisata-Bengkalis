@extends('landing-pages.layout')

@section('content')
    <!-- Culture Category Section -->
    <section id="culture-category" class="culture-category section">

        <!-- Section Title -->
        {{-- <div class="container section-title" data-aos="fade-up">
            <div class="section-title-container d-flex align-items-center justify-content-between">
                <h2>Kulture</h2>
                <p><a href="categories.html">See All Culture</a></p>
            </div>
        </div> --}}
        <!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row">
                <div class="col-md-12">

                    <div class="d-lg-flex post-entry">
                        <!-- Ganti tag <a> berisi <img> menjadi carousel -->
                        <div id="carouselWisata" class="carousel slide me-4 mb-4 mb-lg-0 d-inline-block"
                            data-bs-ride="carousel" style="max-width: 800px;">
                            <div class="carousel-inner rounded">

                                @foreach ($wisata->foto_wisata as $foto)
                                    <?php $aktif = true; ?>
                                    <div class="carousel-item {{ $aktif ? 'active' : '' }}">
                                        <img src="{{ asset('storage') }}/{{ $foto->path }}"
                                            class="d-block w-100 img-fluid" alt="Gambar 1">
                                    </div>
                                    <?php $aktif = false; ?>
                                @endforeach

                                {{-- <div class="carousel-item active">
                                    <img src="/assets/img/post-landscape-6.jpg" class="d-block w-100 img-fluid"
                                        alt="Gambar 1">
                                </div>
                                <div class="carousel-item">
                                    <img src="/assets/img/post-landscape-7.jpg" class="d-block w-100 img-fluid"
                                        alt="Gambar 2">
                                </div>
                                <div class="carousel-item">
                                    <img src="/assets/img/post-landscape-8.jpg" class="d-block w-100 img-fluid"
                                        alt="Gambar 3">
                                </div> --}}

                            </div>

                            <!-- Tombol kontrol slide -->
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselWisata"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselWisata"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>

                            <!-- Indikator bawah -->
                            {{-- <div class="carousel-indicators">
                                <button type="button" data-bs-target="#carouselWisata" data-bs-slide-to="0" class="active"
                                    aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#carouselWisata" data-bs-slide-to="1"
                                    aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#carouselWisata" data-bs-slide-to="2"
                                    aria-label="Slide 3"></button>
                            </div> --}}
                        </div>

                        <div>
                            <div class="post-meta">
                                <span class="date">
                                    <a title="Like" href="{{ url('/like') }}/{{ $wisata->id }}"
                                        class="align-item-center">
                                        <div>
                                            <i
                                                class="bi bi-heart-fill @if ($myLike != null) text-danger @endif"></i>{{ $wisata->like->count() }}
                                        </div>
                                    </a> Culture
                                </span>
                                <span class="mx-1">•</span>
                                <span>Jul 5th '22</span>
                            </div>

                            <h3><a>{{ $wisata->nama }}</a></h3>
                            <h5><a>{{ $wisata->lokasi }}</a></h5>
                            <p style="text-align: justify">{{ $wisata->deskripsi }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        {{-- <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row">
                <div class="col-md-12">

                    <div class="d-lg-flex post-entry">
                        <a href="blog-details.html" class="me-4 thumbnail mb-4 mb-lg-0 d-inline-block">
                            <img src="/assets/img/post-landscape-6.jpg" alt="" class="img-fluid">
                        </a>
                        <div>
                            <div class="post-meta"><span class="date">
                                    <a title="Like" href="{{ url('/like') }}/{{ $wisata->id }}"
                                        class="align-item-center">
                                        <div><i
                                                class="bi bi-heart-fill @if ($myLike != null) text-danger @endif"></i>{{ $wisata->like->count() }}
                                        </div>
                                    </a> Culture</span> <span class="mx-1">•</span>
                                <span>Jul 5th '22</span>
                            </div>
                            <h3><a href="blog-details.html">{{ $wisata->nama }}</a></h3>
                            <p style="text-align: justify">{{ $wisata->deskripsi }}
                            </p>
                            <div class="d-flex align-items-center author">
                                <div class="photo"><img src="/assets/img/person-2.jpg" alt="" class="img-fluid">
                                </div>
                                <div class="name">
                                    <h3 class="m-0 p-0">Wade Warren</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="container mb-3">
            <div id="map" class="w-100 bg-primary" style="height: 25rem"></div>
        </div>

        <div class="container">
            <h3 class="mb-4 text-center">💬 Reviews</h3>

            <!-- Form Tambah Komentar -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Tulis Komentar</h5>
                    <form action="{{ route('wisata.tambah-komentar') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="wisata_id" value="{{ $wisata->id }}">
                        <div class="mb-3">
                            <textarea class="form-control" name="komentar" rows="3" placeholder="Tulis komentar kamu di sini..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Post</button>
                    </form>
                </div>
            </div>

            <!-- Komentar 1 -->
            @foreach ($wisata->komentar as $komentar)
                <div class="comment-box d-flex mb-3">
                    <img width="50" height="70" src="{{ asset('/storage') }}/{{ $komentar->user->foto_profile }}"
                        class="comment-avatar me-3 rounded-circle" alt="avatar">
                    {{-- <img src="https://i.pravatar.cc/50?img=1" class="comment-avatar me-3" alt="avatar"> --}}
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-1">{{ $komentar->user->username }}</h6>
                        </div>
                        <small class="text-muted">{{ date($komentar->created_at) }}</small>
                        <p class="mb-2">{{ $komentar->komentar }}</p>
                        {{-- <button class="btn btn-sm btn-outline-primary">Balas</button> --}}
                    </div>
                </div>
            @endforeach

            <!-- Balasan (Nested Reply) -->
            {{-- <div class="reply-box">
                <div class="comment-box d-flex mb-3">
                    <img src="https://i.pravatar.cc/50?img=3" class="comment-avatar me-3" alt="avatar">
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-1">Admin</h6>
                        </div>
                        <small class="text-muted">1 jam lalu</small>
                        <p class="mb-2">Terima kasih! Kami senang kamu menyukainya 😄</p>
                        <button class="btn btn-sm btn-outline-primary">Balas</button>
                    </div>
                </div>
            </div> --}}

            <!-- Komentar 2 -->
            {{-- <div class="comment-box d-flex mb-3">
                <img src="https://i.pravatar.cc/50?img=5" class="comment-avatar me-3" alt="avatar">
                <div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-1">Dewi Lestari</h6>

                    </div>
                    <small class="text-muted">10 menit lalu</small>
                    <p class="mb-2">Sangat membantu untuk proyek saya. Terima kasih sudah berbagi!</p>
                    <button class="btn btn-sm btn-outline-primary">Balas</button>
                </div>
            </div> --}}

        </div>

    </section><!-- /Culture Category Section -->

    <script>
        var map = L.map('map').setView([{{ $wisata->latitude }}, {{ $wisata->longitude }}], 13);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        var marker = L.marker([{{ $wisata->latitude }}, {{ $wisata->longitude }}]).addTo(map);

        marker.on('click', function(event) {

            window.location.href = `{{ $wisata->link_google_map }}`;

        })
    </script>
@endsection
