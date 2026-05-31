@extends('layouts.app')
@section('title', 'Pendaftaran Berhasil')

@section('content')
<div class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span>›</span>
      <span>Pendaftaran Berhasil</span>
    </div>
    <h1>Pendaftaran Berhasil</h1>
    <p>Terima kasih telah mendaftar. Simpan NISN untuk memeriksa status pendaftaran.</p>
  </div>
</div>
<div class="sukses-page">
  <div class="container">
    <div class="sukses-card">
    <div class="sukses-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    </div>
    <h1>Pendaftaran Berhasil! 🎉</h1>
    <p class="sukses-nama">
      Selamat, <strong>{{ session('nama', 'Calon Murid') }}</strong>!<br/>
      Data pendaftaran kamu telah berhasil kami terima.
    </p>
    <div class="sukses-info-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
      <div>
        <strong>Simpan NISN kamu!</strong><br/>
        Gunakan NISN untuk memantau status pendaftaranmu melalui menu <em>Cek Status</em>.
      </div>
    </div>
    <div class="sukses-steps">
      <div class="sukses-step">
        <div class="sukses-step-icon done">✓</div>
        <span>Formulir terkirim</span>
      </div>
      <div class="sukses-step-line"></div>
      <div class="sukses-step">
        <div class="sukses-step-icon pending">⏳</div>
        <span>Verifikasi admin</span>
      </div>
      <div class="sukses-step-line"></div>
      <div class="sukses-step">
        <div class="sukses-step-icon waiting">📋</div>
        <span>Pengumuman</span>
      </div>
    </div>
    <div class="sukses-actions">
      <a href="{{ route('murid.cek-status') }}" class="btn btn-primary">
        Cek Status Pendaftaran
      </a>
      <a href="{{ route('home') }}" class="btn btn-outline">
        Kembali ke Beranda
      </a>
    </div>
  </div>
</div>
@endsection
