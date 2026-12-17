@extends('layouts.admin')
@section('title', 'Moderasi Forum Laporan')
@section('page_title', 'Moderasi Papan Thread Forum')

@section('content')
  <div class="panel">
    <div class="panel-head">
      <h2>Daftar Thread Forum Masuk</h2>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Pengirim</th>
            <th>Kategori</th>
            <th>Judul &amp; Isi</th>
            <th>Status Publik</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($threads as $thread)
            <tr>
              <td><strong>{{ $thread->nama }}</strong><br><small>{{ $thread->instansi }} ({{ $thread->email }})</small></td>
              <td class="mono">{{ $thread->kategori }}</td>
              <td><strong>{{ $thread->judul }}</strong><p style="color:var(--admin-muted); margin-top:4px;">{{ $thread->isi }}</p></td>
              <td>
                <span class="badge {{ $thread->is_approved ? 'badge-green' : 'badge-amber' }}">
                  {{ $thread->is_approved ? 'Tampil di Publik' : 'Disembunyikan' }}
                </span>
              </td>
              <td style="display:flex; gap:6px;">
                <form action="{{ route('admin.forum.toggle', $thread) }}" method="POST">
                  @csrf @method('PATCH')
                  <button type="submit" class="btn btn-outline">{{ $thread->is_approved ? 'Sembunyikan' : 'Tampilkan' }}</button>
                </form>
                <form action="{{ route('admin.forum.destroy', $thread) }}" method="POST" onsubmit="return confirm('Hapus thread ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5">Belum ada thread forum.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:16px;">{{ $threads->links() }}</div>
  </div>
@endsection
