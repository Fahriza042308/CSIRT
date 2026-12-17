@extends('layouts.admin')
@section('title', 'Manajemen Laporan Insiden')
@section('page_title', 'Daftar Laporan Insiden Siber')

@section('content')
  <div class="panel">
    <div class="panel-head">
      <h2>Tiket Laporan Masuk</h2>
      <form method="GET" style="display:flex; gap:8px; flex-wrap:wrap;">
        <select name="tlp" style="padding:8px; border:1px solid var(--admin-border); border-radius:6px;">
          <option value="">Semua TLP</option>
          <option value="TLP:RED" {{ request('tlp') === 'TLP:RED' ? 'selected' : '' }}>TLP:RED</option>
          <option value="TLP:AMBER" {{ request('tlp') === 'TLP:AMBER' ? 'selected' : '' }}>TLP:AMBER</option>
          <option value="TLP:GREEN" {{ request('tlp') === 'TLP:GREEN' ? 'selected' : '' }}>TLP:GREEN</option>
        </select>
        <select name="kritikalitas" style="padding:8px; border:1px solid var(--admin-border); border-radius:6px;">
          <option value="">Semua Level</option>
          <option value="P1" {{ request('kritikalitas') === 'P1' ? 'selected' : '' }}>P1 (Kritis)</option>
          <option value="P2" {{ request('kritikalitas') === 'P2' ? 'selected' : '' }}>P2 (Tinggi)</option>
          <option value="P3" {{ request('kritikalitas') === 'P3' ? 'selected' : '' }}>P3 (Sedang)</option>
        </select>
        <select name="status" style="padding:8px; border:1px solid var(--admin-border); border-radius:6px;">
          <option value="">Semua Status</option>
          <option value="Menunggu Triase" {{ request('status') === 'Menunggu Triase' ? 'selected' : '' }}>Menunggu Triase</option>
          <option value="Ditangani" {{ request('status') === 'Ditangani' ? 'selected' : '' }}>Ditangani</option>
          <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
      </form>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Tiket</th>
            <th>Instansi Pelapor</th>
            <th>TLP</th>
            <th>Level</th>
            <th>Jenis Insiden</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($incidents as $incident)
            <tr>
              <td class="mono">{{ $incident->ticket_code }}<br><small style="color:var(--admin-muted);">{{ $incident->created_at->format('d M Y H:i') }}</small></td>
              <td>{{ $incident->instansi }}</td>
              <td><span class="badge {{ $incident->tlp === 'TLP:RED' ? 'badge-red' : 'badge-amber' }}">{{ $incident->tlp }}</span></td>
              <td class="mono">{{ $incident->kritikalitas }}</td>
              <td>{{ $incident->jenis_insiden }}</td>
              <td><span class="badge {{ $incident->status === 'Selesai' ? 'badge-green' : 'badge-blue' }}">{{ $incident->status }}</span></td>
              <td style="display:flex; gap:6px;">
                <a href="{{ route('admin.incidents.show', $incident) }}" class="btn btn-outline">Detail &amp; Triase</a>
                <form action="{{ route('admin.incidents.destroy', $incident) }}" method="POST" onsubmit="return confirm('Hapus tiket laporan ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7">Tidak ada data laporan insiden.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:16px;">{{ $incidents->withQueryString()->links() }}</div>
  </div>
@endsection
