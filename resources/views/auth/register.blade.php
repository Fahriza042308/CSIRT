<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - RADNET-CSIRT</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body style="display:flex; align-items:center; justify-content:center; min-height:100vh; padding:20px;">
  <div class="panel" style="width:100%; max-width:420px;">
    <div style="margin-bottom: 20px;">
      <strong style="font-size:1.2rem;">Registrasi Akun User</strong>
      <p style="font-size:0.85rem; color:var(--admin-muted); margin-top:4px;">Akun baru otomatis terdaftar dengan role User (Konstituen).</p>
    </div>

    @if($errors->any())
      <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="form-stack">
      @csrf
      <div class="field">
        <label for="name">Nama Lengkap / PIC</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
      </div>
      <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
      </div>
      <div class="field">
        <label for="password">Kata Sandi (min. 6 karakter)</label>
        <input type="password" id="password" name="password" required>
      </div>
      <div class="field">
        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>
      </div>
      <button type="submit" class="btn btn-primary" style="justify-content:center;">Daftar</button>
    </form>

    <div style="margin-top:16px; font-size:0.84rem;">
      Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
  </div>
</body>
</html>
