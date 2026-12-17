@extends('layouts.admin')
@section('title', 'Detail Triase Insiden')
@section('page_title', 'Detail Tiket ' . $incident->ticket_code)

@section('content')
  <div class="panel">
    <div class="panel-head">
      <h2>{{ $incident->instansi }} &mdash; {{ $incident->jenis_insiden }}</h2>
      <a href="{{ route('admin.incidents.index') }}" class="btn btn-outline">Kembali</a>
    </div>

    <div style="margin-bottom:24px; display:grid; gap:10px; font-size:0.92rem;">
      <div><strong>Klasifikasi:</strong> <span class="badge badge-red">{{ $incident->tlp }}</span> <span class="badge badge-amber">{{ $incident->kritikalitas }}</span></div>
      <div><strong>Waktu Lapor:</strong> {{ $incident->created_at->format('d M Y, H:i') }} WIB</div>
      <div><strong>Kronologi &amp; Aset Terdampak:</strong><p style="margin-top:6px; padding:12px; background:#f8fafc; border:1px solid var(--admin-border); border-radius:6px;">{{ $incident->kronologi }}</p></div>
    </div>

    <form action="{{ route('admin.incidents.update', $incident) }}" method="POST" class="form-stack">
      @csrf @method('PUT')
      <div class="field">
        <label for="status">Perbarui Status Penanganan SOC</label>
        <select id="status" name="status">
          <option value="Menunggu Triase" {{ $incident->status === 'Menunggu Triase' ? 'selected' : '' }}>Menunggu Triase</option>
          <option value="Ditangani" {{ $incident->status === 'Ditangani' ? 'selected' : '' }}>Ditangani</option>
          <option value="Selesai" {{ $incident->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
      </div>
      <div class="field">
        <label for="catatan_soc">Catatan Triase / Tindakan Mitigasi Tim SOC</label>
        <textarea id="catatan_soc" name="catatan_soc" rows="4" placeholder="Catat hasil analisis, blokir IP, atau rekomendasi ke konstituen...">{{ old('catatan_soc', $incident->catatan_soc) }}</textarea>
      </div>
      <button type="submit" class="btn btn-primary" style="width:fit-content;">Simpan Perubahan Tiket</button>
    </form>
  </div>
@endsection
