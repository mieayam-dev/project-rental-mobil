<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Rental Mobil</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v={{ @filemtime(public_path('assets/css/admin.css')) ?: 1 }}">
</head>
<body class="login-body">
    <div class="login-box">
        <div class="login-brand"><span>Rental</span> Mobil</div>
        <div class="login-subtitle">Admin Panel</div>
        <p class="login-desc">Silakan masuk dengan akun administrator untuk mengelola sistem.</p>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="login-form">
            @csrf
            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit" class="login-button">Masuk</button>
        </form>

        <div class="login-footer-link">
            <a href="{{ route('pelanggan.beranda') }}">&larr; Kembali ke halaman pelanggan</a>
        </div>
    </div>
</body>
</html>
