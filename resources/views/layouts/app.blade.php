<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'Ngetop') — Sistem Pendataan Murid Baru</title>
  <meta name="description" content="@yield('meta_description', 'Sistem pendaftaran murid baru online yang mudah dan cepat.')"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  <link rel="stylesheet" href="{{ asset('css/landing-responsive.css') }}">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="container nav-inner">
      <a href="{{ route('home') }}" class="nav-logo">
        <div class="nav-logo-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
          </svg>
        </div>
        <span>MTs Negeri 2 Banyumas</span>
      </a>
      <div class="nav-links">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <!-- <a href="{{ route('murid.create') }}" class="{{ request()->routeIs('murid.create') ? 'active' : '' }}">Daftar Murid</a> -->
        <a href="{{ route('murid.cek-status') }}" class="{{ request()->routeIs('murid.cek-status') ? 'active' : '' }}">Cek Status</a>
      </div>
      <!-- <div class="nav-actions">
        <a href="{{ url('/admin') }}" class="btn-nav-admin" target="_blank">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Panel Admin
        </a>
      </div> -->
      <button class="nav-toggle" id="navToggle" onclick="toggleNav()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </button>
    </div>
    <!-- Mobile menu -->
    <div class="nav-mobile" id="navMobile">
      <a href="{{ route('home') }}">Beranda</a>
      <!-- <a href="{{ route('murid.create') }}">Daftar Murid</a> -->
      <a href="{{ route('murid.cek-status') }}">Cek Status</a>
      <!-- <a href="{{ url('/admin') }}" target="_blank">Panel Admin</a> -->
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <main>
    @if (session('success'))
      <div class="alert alert-success container">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-error container">{{ session('error') }}</div>
    @endif

    @yield('content')
  </main>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container footer-inner">
      <div class="footer-brand">
        <div class="nav-logo-icon" style="width:32px;height:32px">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
          </svg>
        </div>
        <span>MTs Negeri 2 Banyumas</span>
      </div>
      <p class="footer-copy"> Penerimaan Murid Baru Madrasah. © {{ date('Y') }}</p>
    </div>
  </footer>

  <script>
    function toggleNav() {
      document.getElementById('navMobile').classList.toggle('open');
    }
  </script>
  @stack('scripts')
</body>
</html>
