<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Bengkalis</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="/assets/img/favicon.png" rel="icon">
    <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap"
        rel="stylesheet">


    {{-- Animasi Selamat Datang --}}


    <!-- Vendor CSS Files -->
    {{-- <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet"> --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="/assets/css/main.css" rel="stylesheet">

    {{-- Leaftlet --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    {{-- Jquery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>

    <style>
        /* body {
            background-image: url("{{ asset('/assets/img/batik.jpeg') }}");
        } */

        .custom-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
            text-align: center;
            padding: 2rem 1rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            background: #fff;
        }

        .custom-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .custom-card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 1rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .custom-card h5 {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .custom-card p {
            color: #6c757d;
            font-size: 0.95rem;
        }
    </style>

    <style>
        /* body {
            background: linear-gradient(135deg, #f6f8ff, #eef2ff);
            font-family: "Poppins", sans-serif;
        } */

        .section-title {
            font-weight: 800;
            font-size: 3rem;
            letter-spacing: 2px;
            background: linear-gradient(90deg, #1d4ed8, #0ea5e9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .value-card {
            border: none;
            border-radius: 20px;
            padding: 25px;
            background: #ffffff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.14);
        }


        .big-letter {
            font-size: 4rem;
            font-weight: 900;
            color: #0ea5e9;
            line-height: 1;
        }


        .animate-fade {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp .8s forwards;
        }


        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    {{-- Style Visi Misi --}}
    <style>
        .section-title {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #0d6efd;
            margin-bottom: 20px;
        }

        .visi-box {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .visi-box:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .misi-item {
            background: #ffffff;
            border-left: 5px solid #0d6efd;
            padding: 18px 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
            transition: 0.3s;
        }

        .misi-item:hover {
            transform: translateX(6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .fade-in {
            opacity: 0;
            animation: fadeIn 1s forwards ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    {{-- Style List Saran Umum --}}

    <style>
        .list-card:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
        }

        .list-card {
            transition: .2s ease;
        }
    </style>

    {{-- Style Selamat Datang --}}
    <style>
        .hero-video {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }

        .hero-video video {
            position: absolute;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            transform: translate(-50%, -50%);
            object-fit: cover;
            filter: brightness(60%);
        }

        .hero-video .content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: #fff;
        }

        .hero-video .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
            z-index: 1;
        }
    </style>

    @stack('css')

</head>

{{-- <body class="index-page"> --}}

<body>

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container position-relative d-flex align-items-center justify-content-between">

            <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <img src="{{ asset('/assets/img/logo 2.png') }}" alt="">
                <img src="{{ asset('/assets/img/logo.jpeg') }}" alt="">

                <h1 class="sitename">Bengkalis Bedelau</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="{{ url('/') }}" class="active">Beranda</a></li>
                    <li><a href="{{ url('/populer') }}">Populer</a></li>
                    <li><a href="{{ url('/kategori') }}">Kategori</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <div class="header-social-links d-flex">
                @if (session('username') != null)
                    <div class="dropdown">
                        <a class="btn btn-secondary dropdown-toggle text-white" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            {{ session('username') }}
                        </a>

                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ url('/logout') }}">Logout</a></li>
                        </ul>
                    </div>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-sm btn-secondary text-white">Login</a>
                @endif
            </div>
        </div>
    </header>

    <main class="main">

        @yield('content')

    </main>

    <footer id="footer" class="footer bg-success">

        <div class="row">
            <div class="col-md-12 d-flex align-items-center justify-content-center">
                <div class="card mt-3 w-75" style="background-color: #00e031">
                    <h5 class="mt-4 text-center"> Dinas Pariwista, Kebudayaan, Kepemudaan dan Olahraga
                        Kabupaten
                        Bengkalis
                    </h5>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-12">
                <p class="text-center m-0 fw-bold">ALAMAT DAN KONTAK</p>
                <p class="text-center m-0">Jl. Arief Rahman No.24, Bengkalis Kota</p>
                <p class="text-center fw-bold m-0 mb-5">bpariwisata07@gmail.com</p>

            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader">
        {{-- <img class="w-25 h-25" id="image-loader" src="{{ asset('/assets/img/logo.jpeg') }}" alt=""> --}}
    </div>

    <!-- Vendor JS Files -->
    {{-- <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script> --}}
    <script src="/assets/vendor/php-email-form/validate.js"></script>
    <script src="/assets/vendor/aos/aos.js"></script>
    <script src="/assets/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Main JS File -->
    <script src="/assets/js/main.js"></script>

    {{-- Bootstrap js --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
