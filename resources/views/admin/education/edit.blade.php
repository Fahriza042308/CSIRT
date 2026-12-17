@extends('layouts.admin')
@section('title', 'Edit Artikel Edukasi')
@section('page_title', 'Edit Konten Edukasi & Media')

@section('content')
  <div class="panel">
    <form action="{{ route('admin.education.update', $education) }}" method="POST" class="form-stack">
      @csrf @method('PUT')
      <div class="form-row">
        <div class="field">
          <label for="kategori">Kategori</label>
          <select id="kategori" name="kategori">
            @foreach(['berita', 'edukasi', 'panduan', 'regulasi'] as $cat)
              <option value="{{ $cat }}" {{ $education->kategori === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="sumber">Sumber Penerbit</label>
          <input type="text" id="sumber" name="sumber" value="{{ old('sumber', $education->sumber) }}" required>
        </div>
      </div>
      <div class="field">
        <label for="judul">Judul Artikel</label>
        <input type="text" id="judul" name="judul" value="{{ old('judul', $education->judul) }}" required>
      </div>
      <div class="field">
        <label for="ringkasan">Ringkasan Singkat</label>
        <textarea id="ringkasan" name="ringkasan" rows="3" required>{{ old('ringkasan', $education->ringkasan) }}</textarea>
      </div>
      <div class="form-row">
        <div class="field">
          <label for="tanggal_publikasi">Tanggal / Edisi</label>
          <input type="text" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $education->tanggal_publikasi) }}" required>
        </div>
        <div class="field">
          <label for="link_sumber">Tautan Resmi Sumber</label>
          <input type="url" id="link_sumber" name="link_sumber" value="{{ old('link_sumber', $education->link_sumber) }}" required>
        </div>
      </div>
      <div class="field">
        <label for="gambar_url">URL Thumbnail Gambar (Opsional)</label>
        <input type="url" id="gambar_url" name="gambar_url" value="{{ old('gambar_url', $education->gambar_url) }}">
      </div>
      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-primary">Perbarui Artikel</button>
        <a href="{{ route('admin.education.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
@endsection
