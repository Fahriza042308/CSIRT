
@extends('layouts.admin')
@section('title', 'Edit Anggota Tim')
@section('page_title', 'Edit Data Anggota Tim')

@section('content')
  <div class="panel">
    <form action="{{ route('admin.team.update', $team) }}" method="POST" enctype="multipart/form-data" class="form-stack">
      @csrf @method('PUT')
      <div class="form-row">
        <div class="field">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" value="{{ old('nama', $team->nama) }}" required>
        </div>
        <div class="field">
          <label for="inisial">Inisial</label>
          <input type="text" id="inisial" name="inisial" value="{{ old('inisial', $team->inisial) }}" maxlength="4" required>
        </div>
      </div>
      <div class="field">
        <label for="jabatan">Jabatan / Peran</label>
        <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $team->jabatan) }}" required>
      </div>
      <div class="field">
        <label for="foto">Ganti Foto Profil (Kosongkan jika tidak diganti)</label>
        <input type="file" id="foto" name="foto" accept="image/*">
      </div>
      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-primary">Perbarui Data</button>
        <a href="{{ route('admin.team.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
@endsection
