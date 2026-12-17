@extends('layouts.admin')
@section('title', 'Kelola Edukasi & Media')
@section('page_title', 'Manajemen Artikel Edukasi & Media')

@section('content')
  <div class="panel">
    <div class="panel-head">
      <h2>Daftar Artikel, Panduan &amp; Regulasi</h2>
      <a href="{{ route('admin.education.create') }}" class="btn btn-primary">+ Tambah Artikel</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Kategori</th>
            <th>Judul</th>
            <th>Sumber &amp; Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($articles as $article)
            <tr>
              <td><span class="badge badge-blue">{{ ucfirst($article->kategori) }}</span></td>
              <td><strong>{{ $article->judul }}</strong></td>
              <td>{{ $article->sumber }} &bull; {{ $article->tanggal_publikasi }}</td>
              <td style="display:flex; gap:6px;">
                <a href="{{ route('admin.education.edit', $article) }}" class="btn btn-outline">Edit</a>
                <form action="{{ route('admin.education.destroy', $article) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4">Belum ada artikel edukasi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:16px;">{{ $articles->links() }}</div>
  </div>
@endsection
