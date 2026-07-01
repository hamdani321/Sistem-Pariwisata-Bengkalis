<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Pariwisata | Registrasi</title>
    <!-- base:css -->
    <link rel="stylesheet" href="/assets-admin/vendors/typicons.font/font/typicons.css">
    <link rel="stylesheet" href="/assets-admin/vendors/css/vendor.bundle.base.css">

    <link rel="stylesheet" href="/assets-admin/css/vertical-layout-light/style.css">
    <!-- endinject -->
    <link rel="shortcut icon" href="/assets-admin/images/favicon.png" />
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth px-0">
                <div class="row w-100 mx-0">
                    <div class="col-lg-4 mx-auto">
                        <div class="auth-form-light text-left py-5 px-4 px-sm-5">
                            <div class="brand-logo">
                                <img src="{{ asset('/assets/img/logo.jpeg') }}" alt="logo">
                            </div>
                            <h4>Registrasi</h4>
                            {{-- <h6 class="font-weight-light">Selaman Datang Di Registrasi</h6> --}}
                            <form class="pt-3" action="{{ route('auth.register') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <input type="text" name="username" value="{{ old('username') }}"
                                        class="form-control form-control-lg @error('username')
                                        is-invalid
                                    @enderror"
                                        id="exampleInputUsername1" placeholder="Username">
                                    @error('username')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control form-control-lg @error('email')
                                        is-invalid
                                    @enderror"
                                        id="exampleInputEmail1" placeholder="Email">
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="form-group">
                                    <input type="password" name="password"
                                        class="form-control form-control-lg @error('password')
                                        is-invalid
                                    @enderror"
                                        id="exampleInputPassword1" placeholder="Password">
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="password" name="password_confirmation"
                                        class="form-control form-control-lg @error('password_confirmation')
                                        is-invalid
                                    @enderror"
                                        id="exampleInputPassword1" placeholder="Konfirmasi password">
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                {{-- <div class="mb-4">
                                    <div class="form-check">
                                        <label class="form-check-label text-muted">
                                            <input type="checkbox" class="form-check-input">
                                            I agree to all Terms & Conditions
                                        </label>
                                    </div>
                                </div> --}}
                                <div class="mt-3">
                                    <button type="submit"
                                        class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">SIGN
                                        UP</button>
                                </div>
                                <div class="text-center mt-4 font-weight-light">
                                    Sudah punya akun? <a href="{{ url('/login') }}" class="text-primary">Login</a>
                                </div>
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
    <!-- endinject -->
</body>

</html>
