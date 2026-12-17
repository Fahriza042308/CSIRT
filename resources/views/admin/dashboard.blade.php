@extends('layouts.admin')
@section('title', 'Dashboard Admin SOC')
@section('page_title', 'Ringkasan Operasional SOC Surabaya')

@section('content')
  <div class="stat-grid">
    <div class="stat-card">
      <span>Insiden Aktif</span>
      <strong>{{ $openIncidents }} / {{ $totalIncidents }}</strong>
    </div>
    <div class="stat-card">
      <span>Insiden Kritis (P1)</span>
      <strong style="color: var(--admin-red);">{{ $criticalIncidents }}</strong>
    </div>
    <div class="stat-card">
      <span>Buletin Peringatan Siber</span>
      <strong>{{ $totalAlerts }}</strong>
    </div>
    <div class="stat-card">
      <span>Artikel Edukasi &amp; SOP</span>
      <strong>{{ $totalArticles }} / {{ $totalSops }}</strong>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2>5 Laporan Insiden Terbaru</h2>
      <a href="{{ route('admin.incidents.index') }}" class="btn btn-outline">Lihat Semua Tiket</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Kode Tiket</th>
            <th>Instansi</th>
            <th>TLP / Level</th>
            <th>Jenis Insiden</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentIncidents as $item)
            <tr>
              <td class="mono">{{ $item->ticket_code }}</td>
              <td>{{ $item->instansi }}</td>
              <td><span class="badge badge-red">{{ $item->tlp }}</span> <span class="badge badge-amber">{{ $item->kritikalitas }}</span></td>
              <td>{{ $item->jenis_insiden }}</td>
              <td><span class="badge badge-blue">{{ $item->status }}</span></td>
              <td><a href="{{ route('admin.incidents.show', $item) }}" class="btn btn-outline">Triase</a></td>
            </tr>
          @empty
            <tr><td colspan="6">Belum ada laporan insiden masuk.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
