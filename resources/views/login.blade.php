@php
    $bg = 'images/bgrn.jpg';
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | RuangAksara</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 12px;
            background-image: linear-gradient(rgba(0, 0, 0, .25), rgba(0, 0, 0, .25)), url('{{ asset($bg) }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .login-card {
            width: 100%;
            max-width: 365px;
            background: #fff;
            border-radius: 6px;
            border-top: 7px solid #1e2f45;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .35);
            overflow: hidden;
        }
        .login-body { padding: 26px 30px 20px; }
        .login-logo { width: 130px; max-height: 110px; object-fit: contain; }
        .login-title { font-size: 1.9rem; font-weight: 700; color: #1e2f45; margin: 6px 0 2px; }
        .login-footer { background: #f7f8fa; border-top: 1px solid #e5e7eb; text-align: center; padding: 14px; }
        .login-footer a { color: #212529; }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-body">
            <div class="text-center mb-3">
                <img src="{{ asset('images/logo.RuangAksara.jpeg') }}" alt="Logo RuangAksara" class="login-logo">
                <div class="login-title">RuangAksara</div>
                <div class="text-muted">Masuk ke halaman administrator</div>
            </div>

            @if (session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.action') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fs-5 mb-1">Email</label>
                    <input type="text" class="form-control" id="email" name="email"
                        value="{{ old('email') }}" placeholder="Masukkan email" autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fs-5 mb-1">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Masukkan password">
                </div>

                {{-- Kotak akun demo untuk dosen. Hapus blok ini setelah penilaian selesai. --}}
                <div class="alert alert-info mb-3" style="line-height: 1.5;">
                    <div class="fw-bold">Akun Demo</div>
                    <div>Email: adit@example.com</div>
                    <div>Password: aditya123</div>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>

        <div class="login-footer">
            <a href="{{ url('/') }}">&larr; Kembali ke Website</a>
        </div>
    </div>
</body>

</html>