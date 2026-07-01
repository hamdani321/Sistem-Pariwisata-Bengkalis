<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Admin</title>
    <!-- base:css -->
    <link rel="stylesheet" href="/assets-admin/vendors/typicons.font/font/typicons.css">
    <link rel="stylesheet" href="/assets-admin/vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="/assets-admin/css/vertical-layout-light/style.css">
    <link rel="stylesheet" href="/assets-admin/vendors/mdi/css/materialdesignicons.min.css">
    <!-- endinject -->
    <link rel="shortcut icon" href="/assets-admin/images/favicon.png" />
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous"> --}}

</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth px-0">
                <div class="row w-100 mx-0">
                    <div class="col-lg-4 mx-auto">
                        <div class="auth-form-light text-left py-5 px-4 px-sm-5">
                            <div class="brand-logo">
                                {{-- <img src="/assets-admin/images/logo.svg" alt="logo"> --}}

                                <img src="{{ asset('/assets/img/logo.jpeg') }}" alt="">
                            </div>
                            <h4>Selamat Datang Di Sistem Pariwisata Bengkalis</h4>
                            @if (session('message'))
                                <div class="alert alert-success">
                                    {{ session('message') }}
                                </div>
                            @endif

                            @if (session('error-message'))
                                <div class="alert alert-danger">
                                    {{ session('error-message') }}
                                </div>
                            @endif

                            @if (session('warning-message'))
                                <div class="alert alert-warning">
                                    {{ session('warning-message') }}
                                </div>
                            @endif

                            <h6 class="font-weight-light">Sign in to continue.</h6>
                            <form class="pt-3" action="{{ route('auth.login') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <input type="text" name="email" class="form-control form-control-lg"
                                        id="exampleInputEmail1" placeholder="Email">
                                </div>

                                <div class="input-group">
                                    <input type="password" name="password" id="password" placeholder="Password"
                                        class="form-control form-control-lg @error('password') is-invalid @enderror">

                                    {{-- <button type="button" class="input-group-text">
                                        <i class="mdi mdi-eye"></i>
                                    </button> --}}
                                    <span class="input-group-text" id="togglePassword">
                                        <i class="mdi mdi-eye"></i>
                                    </span>
                                </div>

                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                                {{-- <div class="form-group">
                                    <input type="password" name="password" class="form-control form-control-lg"
                                        id="exampleInputPassword1" placeholder="Password">
                                </div> --}}
                                <div class="mt-3">
                                    <button type="submit"
                                        class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">SIGN
                                        IN</button>
                                </div>
                                <div class="my-2 d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        {{-- <label class="form-check-label text-muted">
                                            <input type="checkbox" class="form-check-input">
                                            Keep me signed in
                                        </label> --}}
                                    </div>
                                    <a href="/registrasi" class="auth-link text-black">Registrasi</a>
                                </div>
                                {{-- <div class="mb-2">
                                    <button type="button" class="btn btn-block btn-facebook auth-form-btn">
                                        <i class="typcn typcn-social-facebook-circular mr-2"></i>Connect using facebook
                                    </button>
                                </div>
                                <div class="text-center mt-4 font-weight-light">
                                    Don't have an account? <a href="register.html" class="text-primary">Create</a>
                                </div> --}}
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- base:js -->
    <script src="/assets-admin/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- inject:js -->
    <script src="/assets-admin/js/off-canvas.js"></script>
    <script src="/assets-admin/js/hoverable-collapse.js"></script>
    <script src="/assets-admin/js/template.js"></script>
    <script src="/assets-admin/js/settings.js"></script>
    <script src="/assets-admin/js/todolist.js"></script>

    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script> --}}

    <!-- endinject -->

    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const password = document.querySelector("#password");

        togglePassword.addEventListener("click", function() {

            // Toggle tipe input
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);

            // Toggle icon
            this.querySelector("i").classList.toggle("mdi-eye");
            this.querySelector("i").classList.toggle("mdi-eye-off");
        });
    </script>
</body>

</html>
