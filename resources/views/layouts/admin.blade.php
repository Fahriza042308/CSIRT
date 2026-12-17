<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin SOC - RADNET-CSIRT')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div>
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
          <img src="{{ asset('img/radnet.png') }}" alt="Logo">
          <div>
            <strong>RADNET-CSIRT</strong>
            <span>Panel Kendali SOC</span>
          </div>
        </a>

        <nav class="admin-nav">
          <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge"></i> Dashboard
          </a>

          <div class="admin-nav-label">Operasional Insiden</div>
          <a href="{{ route('admin.incidents.index') }}" class="{{ request()->routeIs('admin.incidents.*') ? 'active' : '' }}">
            <i class="fa-solid fa-triangle-exclamation"></i> Laporan Insiden
          </a>
          <a href="{{ route('admin.forum.index') }}" class="{{ request()->routeIs('admin.forum.*') ? 'active' : '' }}">
            <i class="fa-solid fa-comments"></i> Moderasi Forum
          </a>

          <div class="admin-nav-label">Manajemen Konten</div>
          <a href="{{ route('admin.alerts.index') }}" class="{{ request()->routeIs('admin.alerts.*') ? 'active' : '' }}">
            <i class="fa-solid fa-shield-virus"></i> Peringatan Siber
          </a>
          <a href="{{ route('admin.education.index') }}" class="{{ request()->routeIs('admin.education.*') ? 'active' : '' }}">
            <i class="fa-solid fa-book-open"></i> Edukasi &amp; Media
          </a>
          <a href="{{ route('admin.sop.index') }}" class="{{ request()->routeIs('admin.sop.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-pdf"></i> Dokumen SOP
          </a>
          <a href="{{ route('admin.team.index') }}" class="{{ request()->routeIs('admin.team.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i> Tim CSIRT
          </a>
        </nav>
      </div>

      <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 16px;">
        <a href="{{ route('beranda') }}" class="btn btn-outline" style="width: 100%; justify-content: center; margin-bottom: 8px;">
          <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Portal Publik
        </a>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center;">
            <i class="fa-solid fa-right-from-bracket"></i> Keluar
          </button>
        </form>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <div>
          <strong>@yield('page_title', 'Dashboard SOC')</strong>
        </div>
        <div class="mono" style="font-size: 0.82rem; color: var(--admin-muted);">
          {{ auth()->user()->name }} (ADMIN)
        </div>
      </header>

      <main class="admin-content">
        @if(session('success'))
          <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
          <div class="alert-error">
            <ul style="margin-left: 18px;">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>
</body>
</html>
