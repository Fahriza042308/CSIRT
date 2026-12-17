@extends('layouts.admin')
@section('title', 'Tambah Anggota Tim')
@section('page_title', 'Tambah Anggota Tim RADNET-CSIRT')

@section('content')
  <div class="panel">
    <form action="{{ route('admin.team.store') }}" method="POST" enctype="multipart/form-data" class="form-stack">
      @csrf
      <div class="form-row">
        <div class="field">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
        </div>
        <div class="field">
          <label for="inisial">Inisial (2–3 Huruf)</label>
          <input type="text" id="inisial" name="inisial" value="{{ old('inisial') }}" maxlength="4" placeholder="Contoh: CD" required>
        </div>
      </div>
      <div class="field">
        <label for="jabatan">Jabatan / Peran</label>
        <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', 'Anggota Tim RADNET-CSIRT') }}" required>
      </div>
      <div class="field">
        <label for="foto">Foto Profil (Opsional, JPG/PNG maks. 2 MB)</label>
        <input type="file" id="foto" name="foto" accept="image/*">
      </div>
      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-primary">Simpan Anggota</button>
        <a href="{{ route('admin.team.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
@endsection
