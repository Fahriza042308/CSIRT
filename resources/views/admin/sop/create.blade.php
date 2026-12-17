@extends('layouts.admin')
@section('title', 'Unggah PDF SOP')
@section('page_title', 'Unggah Dokumen SOP Baru')

@section('content')
  <div class="panel">
    <form action="{{ route('admin.sop.store') }}" method="POST" enctype="multipart/form-data" class="form-stack">
      @csrf
      <div class="form-row">
        <div class="field">
          <label for="kode_sop">Kode Dokumen SOP</label>
          <input type="text" id="kode_sop" name="kode_sop" value="{{ old('kode_sop') }}" placeholder="Contoh: SOP-01" required>
        </div>
        <div class="field">
          <label for="kategori_halaman">Tampilkan di Halaman</label>
          <select id="kategori_halaman" name="kategori_halaman">
            <option value="edukasi">Edukasi &amp; Media</option>
            <option value="pelaporan">Hubungi Kami (Pelaporan)</option>
          </select>
        </div>
      </div>
      <div class="field">
        <label for="judul">Judul SOP</label>
        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Triase & Eskalasi Insiden Siber" required>
      </div>
      <div class="field">
        <label for="deskripsi">Deskripsi Singkat</label>
        <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi') }}" required>
      </div>
      <div class="field">
        <label for="file_pdf">Berkas PDF (Maks. 5 MB)</label>
        <input type="file" id="file_pdf" name="file_pdf" accept="application/pdf" required>
      </div>
      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-primary">Unggah SOP</button>
        <a href="{{ route('admin.sop.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
@endsection
