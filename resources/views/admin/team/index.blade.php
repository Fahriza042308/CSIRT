@extends('layouts.admin')
@section('title', 'Kelola Tim CSIRT')
@section('page_title', 'Manajemen Personel RADNET-CSIRT')

@section('content')
  <div class="panel">
    <div class="panel-head">
      <h2>Anggota Tim RADNET-CSIRT</h2>
      <a href="{{ route('admin.team.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Foto / Inisial</th>
            <th>Nama Lengkap</th>
            <th>Jabatan / Peran</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($members as $member)
            <tr>
              <td>
                @if($member->foto_path)
                  <img src="{{ asset($member->foto_path) }}" alt="{{ $member->nama }}" style="width:48px; height:48px; object-fit:cover; border-radius:6px;">
                @else
                  <span class="badge badge-blue mono">{{ $member->inisial }}</span>
                @endif
              </td>
              <td><strong>{{ $member->nama }}</strong></td>
              <td>{{ $member->jabatan }}</td>
              <td style="display:flex; gap:6px;">
                <a href="{{ route('admin.team.edit', $member) }}" class="btn btn-outline">Edit</a>
                <form action="{{ route('admin.team.destroy', $member) }}" method="POST" onsubmit="return confirm('Hapus anggota tim ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4">Belum ada data anggota tim.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
