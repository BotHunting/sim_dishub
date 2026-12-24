<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — {{ $instansi->nama_singkat }}</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.72), rgba(30, 58, 138, 0.65)), url('{{ asset('assets/img/login.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Poppins', 'Open Sans', sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
            padding: 2.5rem 2rem;
        }

        .auth-logo img { width: 84px; height: 84px; object-fit: contain; }
        .auth-title { font-size: 1.6rem; font-weight: 700; color: #0f172a; margin-bottom: .25rem; }
        .auth-sub { color: #64748b; font-size: .9rem; margin-bottom: 1.5rem; }
        .form-label { font-weight: 600; font-size: .85rem; color: #334155; }
        .form-control { padding: .7rem .9rem; border-radius: 10px; border: 1px solid #cbd5e1; }
        .form-control:focus { border-color: #1877f2; box-shadow: 0 0 0 .2rem rgba(24, 119, 242, .15); }
        .btn-login { width: 100%; padding: .75rem; border-radius: 10px; background: #1877f2; border: none; font-weight: 600; }
        .btn-login:hover { background: #166fe5; }
        .help-block { color: #dc2626; font-size: .8rem; margin-top: .3rem; }
        .auth-links { display: flex; justify-content: space-between; align-items: center; margin-top: 1rem; font-size: .85rem; }
        .auth-links a { color: #1877f2; text-decoration: none; }
        .auth-links a:hover { text-decoration: underline; }
    </style>
</head>

<body>
    <div class="auth-card">
        <div class="auth-logo text-center mb-3">
            <img src="{{ asset('assets/img/favicon.png') }}" alt="Logo {{ $instansi->nama_singkat }}">
        </div>
        <h1 class="auth-title text-center">Masuk ke Sistem</h1>
        <p class="auth-sub text-center">Sistem Informasi {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
        @endif
        @if (session('status'))
            <div class="alert alert-success py-2">{{ session('status') }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="post">
            @csrf
            @if($redirect !== '')
                <input type="hidden" name="redirect" value="{{ $redirect }}">
            @endif
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                <div class="help-block">@error('username'){{ $message }}@enderror</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan password" required>
                <div class="help-block">@error('password'){{ $message }}@enderror</div>
            </div>
            <button type="submit" class="btn btn-primary btn-login">Login</button>
            <div class="auth-links">
                <span>Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a></span>
                <a href="{{ url('/') }}">&larr; Kembali ke Beranda</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
