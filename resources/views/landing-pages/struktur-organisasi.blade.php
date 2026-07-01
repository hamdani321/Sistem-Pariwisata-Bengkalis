@extends('landing-pages.index')

@section('content2')
    <section id="struktur-organisasi">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <h2 class="text-center mb-4">Struktur Organisasi</h2>
            <div id="cardCarouselPariwisata" class="carousel slide" data-bs-ride="carousel">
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
                <button class="carousel-control-prev" type="button" data-bs-target="#cardCarouselPariwisata"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#cardCarouselPariwisata"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

    </section>
@endsection
