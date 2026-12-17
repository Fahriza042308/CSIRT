<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - RADNET-CSIRT</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body style="display:flex; align-items:center; justify-content:center; min-height:100vh; padding:20px;">
  <div class="panel" style="width:100%; max-width:420px;">
    <div style="margin-bottom: 20px;">
      <strong style="font-size:1.2rem;">Masuk ke RADNET-CSIRT</strong>
      <p style="font-size:0.85rem; color:var(--admin-muted); margin-top:4px;">Gunakan akun Admin SOC atau Konstituen terdaftar.</p>
    </div>

    @if($errors->any())
      <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="form-stack">
      @csrf
      <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
      </div>
      <div class="field">
        <label for="password">Kata Sandi</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="justify-content:center;">Masuk</button>
    </form>

    <div style="margin-top:16px; font-size:0.84rem; display:flex; justify-content:space-between;">
      <a href="{{ route('beranda') }}">Kembali ke Beranda</a>
      <a href="{{ route('register') }}">Daftar Akun User</a>
    </div>
  </div>
</body>
</html>
