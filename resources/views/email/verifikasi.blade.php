<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Verifikasi Akun</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8; padding:20px;">
        <tr>
            <td align="center">

                <!-- Container -->
                <table width="500" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.08);">

                    <!-- Header -->
                    <tr>
                        <td
                            style="background:linear-gradient(135deg,#4f46e5,#6366f1); padding:30px; text-align:center; color:#ffffff;">
                            <h1 style="margin:0; font-size:24px;">Verifikasi Akun Anda</h1>
                            <p style="margin:5px 0 0 0; font-size:14px; opacity:0.9;">
                                Satu langkah lagi untuk mengaktifkan akun Anda
                            </p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px; color:#333333;">

                            <p style="font-size:16px; margin:0 0 15px 0;">
                                Halo <strong>{{ $user->username }}</strong>,
                            </p>

                            <p style="font-size:14px; line-height:1.6; margin:0 0 20px 0;">
                                Terima kasih telah mendaftar. Silakan klik tombol di bawah ini untuk memverifikasi akun
                                Anda dan mulai menggunakan layanan kami.
                            </p>

                            <!-- Button -->
                            <div style="text-align:center; margin:30px 0;">
                                <a href="http://10.10.60.194:8000/auth/verifikasi/{{ $user->id }}"
                                    style="background:linear-gradient(135deg,#4f46e5,#6366f1);
                                          color:#ffffff;
                                          padding:14px 30px;
                                          text-decoration:none;
                                          border-radius:6px;
                                          font-size:16px;
                                          font-weight:bold;
                                          display:inline-block;">
                                    Verifikasi Akun
                                </a>
                                {{-- <a href="{{ url('/auth/verifikasi') }}/{{ $user->id }}"
                                    style="background:linear-gradient(135deg,#4f46e5,#6366f1);
                                          color:#ffffff;
                                          padding:14px 30px;
                                          text-decoration:none;
                                          border-radius:6px;
                                          font-size:16px;
                                          font-weight:bold;
                                          display:inline-block;">
                                    Verifikasi Akun
                                </a> --}}
                            </div>

                            <p style="font-size:13px; color:#666; line-height:1.6;">
                                Jika tombol tidak bekerja, salin dan tempel link berikut ke browser Anda:
                            </p>

                            <p style="font-size:12px; word-break:break-all; color:#4f46e5;">
                                Verfiikasi
                            </p>

                            <hr style="border:none; border-top:1px solid #eeeeee; margin:25px 0;">

                            <p style="font-size:12px; color:#999999;">
                                Jika Anda tidak membuat akun, abaikan email ini.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f9fafb; padding:20px; text-align:center; font-size:12px; color:#888888;">
                            © {{ date('Y') }} Nama Aplikasi Anda<br>
                            Semua hak dilindungi.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
