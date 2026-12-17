@extends('layouts.admin')
@section('title', 'Kelola Dokumen SOP')
@section('page_title', 'Manajemen Dokumen SOP (PDF)')

@section('content')
  <div class="panel">
    <div class="panel-head">
      <h2>Daftar Dokumen SOP Resmi</h2>
      <a href="{{ route('admin.sop.create') }}" class="btn btn-primary">+ Unggah PDF SOP</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Kode</th>
            <th>Judul &amp; Deskripsi</th>
            <th>Halaman Tampil</th>
            <th>Berkas PDF</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($sops as $sop)
            <tr>
              <td class="mono">{{ $sop->kode_sop }}</td>
              <td><strong>{{ $sop->judul }}</strong><br><small style="color:var(--admin-muted);">{{ $sop->deskripsi }}</small></td>
              <td><span class="badge badge-blue">{{ ucfirst($sop->kategori_halaman) }}</span></td>
              <td><a href="{{ asset('storage/' . $sop->file_path) }}" target="_blank" class="btn btn-outline">Lihat PDF</a></td>
              <td style="display:flex; gap:6px;">
                <a href="{{ route('admin.sop.edit', $sop) }}" class="btn btn-outline">Edit</a>
                <form action="{{ route('admin.sop.destroy', $sop) }}" method="POST" onsubmit="return confirm('Hapus dokumen SOP ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5">Belum ada file PDF SOP yang diunggah.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="margin-top:16px;">{{ $sops->links() }}</div>
  </div>
@endsection
