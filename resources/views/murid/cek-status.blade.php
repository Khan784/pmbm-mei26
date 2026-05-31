@extends('layouts.app')
@section('title', 'Cek Status Pendaftaran')

@section('content')
<div class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span>›</span>
      <span>Cek Status</span>
    </div>
    <h1>Cek Status Pendaftaran</h1>
    <p>Masukkan NISN kamu untuk mengetahui status pendaftaran.</p>
  </div>
</div>

<div class="container cek-page">
  <!-- SEARCH BOX -->
  <div class="cek-search-card">
    <form action="{{ route('murid.cek-status') }}" method="GET" class="cek-form">
      <div class="cek-input-group">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text"
               name="nisn"
               value="{{ $nisn ?? '' }}"
               placeholder="Masukkan 10 digit NISN..."
               maxlength="10"
               pattern="\d{10}"
               class="cek-input"/>
        <button type="submit" class="btn btn-primary">Cek Sekarang</button>
      </div>
    </form>
  </div>

  @if ($nisn && !$murid)
    <div class="cek-result">
      <div class="cek-not-found">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        <h2>Data Tidak Ditemukan</h2>
        <p>NISN <strong>{{ $nisn }}</strong> tidak terdaftar dalam sistem. Pastikan NISN yang kamu masukkan benar.</p>
        <a href="{{ route('murid.create') }}" class="btn btn-primary">Daftar Sekarang</a>
      </div>
    </div>
  @endif

  @if ($murid)
    <div class="cek-result">
      <div class="result-card">
        <div class="result-header">
          <div class="result-avatar">
            @if ($murid->foto)
              <img src="{{ asset('storage/' . $murid->foto) }}" alt="Foto"/>
            @else
              <span>{{ $murid->initials }}</span>
            @endif
          </div>
          <div class="result-identity">
            <h2>{{ $murid->nama_lengkap }}</h2>
            <div class="result-meta">NISN: <strong>{{ $murid->nisn }}</strong> · Kelas {{ $murid->kelas }}</div>
          </div>
          <div class="result-status status-{{ strtolower($murid->status) }}">
            @if ($murid->status === 'Diterima')
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            @elseif ($murid->status === 'Ditolak')
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            @else
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            @endif
            {{ $murid->status }}
          </div>
        </div>

        <div class="result-body">
          <div class="result-grid">
            <div class="result-item">
              <label>Jenis Kelamin</label>
              <span>{{ $murid->jenis_kelamin }}</span>
            </div>
            <div class="result-item">
              <label>Tempat, Tgl. Lahir</label>
              <span>{{ $murid->tempat_lahir }}, {{ $murid->tanggal_lahir->format('d M Y') }}</span>
            </div>
            <div class="result-item">
              <label>Agama</label>
              <span>{{ $murid->agama ?? '—' }}</span>
            </div>
            <div class="result-item">
              <label>Asal Sekolah</label>
              <span>{{ $murid->asal_sekolah ?? '—' }}</span>
            </div>
            <div class="result-item">
              <label>Telepon</label>
              <span>{{ $murid->telepon }}</span>
            </div>
            <div class="result-item">
              <label>Tanggal Daftar</label>
              <span>{{ $murid->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
          </div>

          @if ($murid->catatan)
            <div class="result-catatan">
              <label>Catatan dari Admin:</label>
              <p>{{ $murid->catatan }}</p>
            </div>
          @endif
        </div>

        <div class="result-footer">
          @if ($murid->status === 'Diterima')
            <div class="result-msg success">
              🎉 Selamat! Kamu diterima. Silakan datang ke sekolah untuk proses selanjutnya.
            </div>
          @elseif ($murid->status === 'Ditolak')
            <div class="result-msg danger">
              Mohon maaf, pendaftaranmu tidak dapat dilanjutkan. Silakan hubungi sekolah untuk informasi lebih lanjut.
            </div>
          @else
            <div class="result-msg warning">
              ⏳ Pendaftaranmu sedang dalam proses verifikasi. Pantau terus halaman ini.
            </div>
          @endif
        </div>
      </div>
    </div>
  @endif

  @if (!$nisn)
    <div class="cek-empty">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
      <p>Masukkan NISN di atas untuk mengecek status pendaftaranmu.</p>
    </div>
  @endif
</div>
@endsection
