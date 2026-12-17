@extends('layouts.admin')
@section('title', 'Kelola Peringatan Siber')
@section('page_title', 'Manajemen Peringatan Siber')

@section('content')
  <div class="panel">
    <div class="panel-head">
      <h2>Buletin Kerentanan &amp; Serangan Siber</h2>
      <a href="{{ route('admin.alerts.create') }}" class="btn btn-primary">+ Tambah Peringatan</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Tag</th>
            <th>Keparahan</th>
            <th>Judul &amp; Mitigasi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($alerts as $alert)
            <tr>
              <td class="mono">{{ $alert->tag }}</td>
              <td><span class="badge {{ $alert->severity === 'kritis' ? 'badge-red' : 'badge-amber' }}">{{ strtoupper($alert->severity) }}</span></td>
              <td><strong>{{ $alert->judul }}</strong><p style="color:var(--admin-muted); margin-top:4px;">{{ Str::limit($alert->mitigasi, 120) }}</p></td>
              <td style="display:flex; gap:6px;">
                <a href="{{ route('admin.alerts.edit', $alert) }}" class="btn btn-outline">Edit</a>
                <form action="{{ route('admin.alerts.destroy', $alert) }}" method="POST" onsubmit="return confirm('Hapus peringatan ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4">Belum ada buletin peringatan siber.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:16px;">{{ $alerts->links() }}</div>
  </div>
@endsection
