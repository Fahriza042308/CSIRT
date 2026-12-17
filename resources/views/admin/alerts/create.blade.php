@extends('layouts.admin')
@section('title', 'Tambah Peringatan Siber')
@section('page_title', 'Tambah Buletin Peringatan Siber')

@section('content')
  <div class="panel">
    <form action="{{ route('admin.alerts.store') }}" method="POST" class="form-stack">
      @csrf
      <div class="form-row">
        <div class="field">
          <label for="tag">Tag Kategori (Mono)</label>
          <input type="text" id="tag" name="tag" value="{{ old('tag') }}" placeholder="Contoh: WEB SHELL • PHP2SHELL" required>
        </div>
        <div class="field">
          <label for="severity">Tingkat Keparahan</label>
          <select id="severity" name="severity">
            <option value="kritis">Kritis</option>
            <option value="tinggi">Tinggi</option>
            <option value="sedang">Sedang-Tinggi</option>
          </select>
        </div>
      </div>
      <div class="field">
        <label for="judul">Judul Buletin</label>
        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required>
      </div>
      <div class="field">
        <label for="ringkasan">Ringkasan Ancaman</label>
        <textarea id="ringkasan" name="ringkasan" rows="3" required>{{ old('ringkasan') }}</textarea>
      </div>
      <div class="field">
        <label for="mitigasi">Langkah Mitigasi Teknis</label>
        <textarea id="mitigasi" name="mitigasi" rows="3" required>{{ old('mitigasi') }}</textarea>
      </div>
      <div class="field">
        <label for="gambar_url">URL Gambar Ilustrasi (Opsional)</label>
        <input type="url" id="gambar_url" name="gambar_url" value="{{ old('gambar_url') }}">
      </div>
      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-primary">Simpan Buletin</button>
        <a href="{{ route('admin.alerts.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
@endsection
