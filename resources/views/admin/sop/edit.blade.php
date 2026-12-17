@extends('layouts.admin')
@section('title', 'Edit Dokumen SOP')
@section('page_title', 'Edit Dokumen SOP')

@section('content')
  <div class="panel">
    <form action="{{ route('admin.sop.update', $sop) }}" method="POST" enctype="multipart/form-data" class="form-stack">
      @csrf @method('PUT')
      <div class="form-row">
        <div class="field">
          <label for="kode_sop">Kode Dokumen SOP</label>
          <input type="text" id="kode_sop" name="kode_sop" value="{{ old('kode_sop', $sop->kode_sop) }}" required>
        </div>
        <div class="field">
          <label for="kategori_halaman">Tampilkan di Halaman</label>
          <select id="kategori_halaman" name="kategori_halaman">
            <option value="edukasi" {{ $sop->kategori_halaman === 'edukasi' ? 'selected' : '' }}>Edukasi &amp; Media</option>
            <option value="pelaporan" {{ $sop->kategori_halaman === 'pelaporan' ? 'selected' : '' }}>Hubungi Kami (Pelaporan)</option>
          </select>
        </div>
      </div>
      <div class="field">
        <label for="judul">Judul SOP</label>
        <input type="text" id="judul" name="judul" value="{{ old('judul', $sop->judul) }}" required>
      </div>
      <div class="field">
        <label for="deskripsi">Deskripsi Singkat</label>
        <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi', $sop->deskripsi) }}" required>
      </div>
      <div class="field">
        <label for="file_pdf">Ganti Berkas PDF (Kosongkan jika tidak diganti)</label>
        <input type="file" id="file_pdf" name="file_pdf" accept="application/pdf">
      </div>
      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('admin.sop.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
@endsection
