@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

<!-- HERO SECTION -->
<section class="hero">
  <div class="hero-bg">
    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>
  </div>
  <div class="container hero-inner">
    <div class="hero-content">
      <div class="hero-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        Penerimaan Murid Baru Madrasah {{ date('Y') }}/{{ date('Y')+1 }}
      </div>
      <h1 class="hero-title">Daftar Sekarang,<br/><span class="gradient-text">Mulai Perjalananmu!</span></h1>
      <p class="hero-desc">Sistem pendaftaran murid baru yang mudah, cepat, dan transparan. Isi formulir online dan pantau status pendaftaranmu kapan saja.</p>
      <div class="hero-actions">
        <a href="{{ route('murid.create') }}" class="btn btn-primary btn-lg">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>
          Daftar Murid Baru
        </a>
        <a href="{{ route('murid.cek-status') }}" class="btn btn-outline btn-lg">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
          Cek Status
        </a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-card-stack">
        <div class="hcard hcard-back"></div>
        <div class="hcard hcard-mid"></div>
        <div class="hcard hcard-front">
          <div class="hcard-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
          </div>
          <div class="hcard-title">Statistik Pendaftaran</div>
          <div class="hcard-sub">Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}</div>
          <div class="hcard-stats">
            <div class="hcard-stat">
              <div class="hcard-stat-val">{{ $totalMurid }}</div>
              <div class="hcard-stat-label">Terdaftar</div>
            </div>
            <div class="hcard-divider"></div>
            <div class="hcard-stat">
              <div class="hcard-stat-val">{{ $totalDiterima }}</div>
              <div class="hcard-stat-label">Diterima</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section-alt">
  <div class="container">
    <div class="section-header">
      <h2>Cara Pendaftaran</h2>
      <p>Proses pendaftaran mudah hanya dalam 3 langkah</p>
    </div>
    <div class="steps-grid">
      <div class="step-card">
        <div class="step-num">01</div>
        <div class="step-icon" style="background:rgba(99,102,241,.12);color:#6366f1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <h3>Isi Formulir</h3>
        <p>Lengkapi data diri dan data orang tua / wali dengan benar dan lengkap.</p>
      </div>
      <div class="step-arrow">→</div>
      <div class="step-card">
        <div class="step-num">02</div>
        <div class="step-icon" style="background:rgba(16,185,129,.12);color:#10b981">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <h3>Kirim & Tunggu</h3>
        <p>Submit formulir dan simpan NISN kamu untuk memantau status pendaftaran.</p>
      </div>
      <div class="step-arrow">→</div>
      <div class="step-card">
        <div class="step-num">03</div>
        <div class="step-icon" style="background:rgba(245,158,11,.12);color:#f59e0b">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <h3>Cek Pengumuman</h3>
        <p>Pantau status penerimaan melalui menu Cek Status menggunakan NISN kamu.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section">
  <div class="container cta-inner">
    <div class="cta-badge">Jangan Lewatkan!</div>
    <h2>Pendaftaran Murid Baru Masih Dibuka</h2>
    <p>Segera daftarkan diri kamu sebelum kuota penuh. Proses mudah dan cepat!</p>
    <a href="{{ route('murid.create') }}" class="btn btn-white btn-lg">
      Daftar Sekarang →
    </a>
  </div>
</section>

@endsection
