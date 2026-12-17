@extends('layouts.admin')
@section('title', 'Edit Peringatan Siber')
@section('page_title', 'Edit Buletin Peringatan Siber')

@section('content')
  <div class="panel">
    <form action="{{ route('admin.alerts.update', $alert) }}" method="POST" class="form-stack">
      @csrf @method('PUT')
      <div class="form-row">
        <div class="field">
          <label for="tag">Tag Kategori</label>
          <input type="text" id="tag" name="tag" value="{{ old('tag', $alert->tag) }}" required>
        </div>
        <div class="field">
          <label for="severity">Tingkat Keparahan</label>
          <select id="severity" name="severity">
            <option value="kritis" {{ $alert->severity === 'kritis' ? 'selected' : '' }}>Kritis</option>
            <option value="tinggi" {{ $alert->severity === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
            <option value="sedang" {{ $alert->severity === 'sedang' ? 'selected' : '' }}>Sedang-Tinggi</option>
          </select>
        </div>
      </div>
      <div class="field">
        <label for="judul">Judul Buletin</label>
        <input type="text" id="judul" name="judul" value="{{ old('judul', $alert->judul) }}" required>
      </div>
      <div class="field">
        <label for="ringkasan">Ringkasan Ancaman</label>
        <textarea id="ringkasan" name="ringkasan" rows="3" required>{{ old('ringkasan', $alert->ringkasan) }}</textarea>
      </div>
      <div class="field">
        <label for="mitigasi">Langkah Mitigasi Teknis</label>
        <textarea id="mitigasi" name="mitigasi" rows="3" required>{{ old('mitigasi', $alert->mitigasi) }}</textarea>
      </div>
      <div class="field">
        <label for="gambar_url">URL Gambar Ilustrasi (Opsional)</label>
        <input type="url" id="gambar_url" name="gambar_url" value="{{ old('gambar_url', $alert->gambar_url) }}">
      </div>
      <div style="display:flex; gap:8px;">
        <button type="submit" class="btn btn-primary">Perbarui Buletin</button>
        <a href="{{ route('admin.alerts.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
@endsection
