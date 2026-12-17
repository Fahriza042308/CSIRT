<header class="site-header">
    <div class="topbar">
      <div class="container topbar-inner">
        <div class="topbar-left">
          <a href="tel:15027478">
            <i class="fa-solid fa-phone-volume topbar-hotline-icon" aria-hidden="true"></i>
            24/7 Hotline: <strong class="mono">150-CSIRT</strong>
          </a>
          <a href="mailto:csirt@rad.net.id">
            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
            <span class="mono">csirt@rad.net.id</span>
          </a>
        </div>
        <div class="topbar-right">
          <button type="button" class="mono pgp-tag" id="copyPgp" title="Salin Key ID PGP">
            PGP: 0x9B4F81C2 <i class="fa-regular fa-copy" aria-hidden="true"></i>
          </button>
          <span class="topbar-divider" aria-hidden="true">|</span>
          <span class="mono">SOC Surabaya</span>
        </div>
      </div>
    </div>

    <nav class="navbar" aria-label="Navigasi utama">
      <div class="container navbar-inner">
        <a href="{{ route('beranda') }}" class="brand">
          <img src="{{ asset('img/radnet.png') }}" alt="Logo PT Radnet Digital Indonesia" class="brand-logo" width="3441" height="1680">
          <div class="brand-text">
            <strong>RADNET-CSIRT</strong>
            <span>PT Radnet Digital Indonesia</span>
          </div>
        </a>
        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-controls="navLinks" aria-expanded="false">
          <i class="fa-solid fa-bars" aria-hidden="true"></i>
          <span>Menu</span>
        </button>
        <ul class="nav-links" id="navLinks">
          <li>
            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">Profil</a>
          </li>
          <li>
            <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
          </li>
          <li>
            <a href="{{ route('peringatan') }}" class="{{ request()->routeIs('peringatan') ? 'active' : '' }}">Peringatan Siber</a>
          </li>
          <li>
            <a href="{{ route('edukasi') }}" class="{{ request()->routeIs('edukasi') ? 'active' : '' }}">Edukasi &amp; Media</a>
          </li>
          <li>
            <a href="{{ route('hubungikami') }}" class="{{ request()->routeIs('hubungikami') ? 'active' : '' }}">Hubungi Kami</a>
          </li>
          <li>
            <button type="button" class="btn-lapor open-incident-modal">
              <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Lapor Insiden
            </button>
          </li>

          @guest
            <li><a href="{{ route('login') }}" class="mono">Login</a></li>
          @else
            @if(auth()->user()->isAdmin())
              <li><a href="{{ route('admin.dashboard') }}" class="mono">Panel Admin</a></li>
            @endif
            <li>
              <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="mono" style="background:none; border:none; color:inherit; cursor:pointer; font:inherit; padding:0;">Keluar</button>
              </form>
            </li>
          @endguest
        </ul>
      </div>
    </nav>
  </header>

  @if(session('success'))
    <div style="background:#dcfce7; border-bottom:1px solid #86efac; color:#166534; padding:12px 0; text-align:center; font-size:0.9rem; font-weight:600;">
      <div class="container">{{ session('success') }}</div>
    </div>
  @endif
