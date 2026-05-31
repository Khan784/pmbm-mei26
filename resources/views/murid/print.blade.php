<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cetak Data Murid - {{ $murid->nama_lengkap }}</title>
  <style>
    @page {
      size: A4 portrait;
      margin: 15mm;
    }
    body {
      margin: 0;
      font-family: 'Helvetica', 'Arial', sans-serif;
      color: #222;
      background: #f4f5f7;
      line-height: 1;
    }
    .print-wrapper {
      width: 100%;
      max-width: 840px;
      margin: 0 auto;
      padding: 24px;
      box-sizing: border-box;
    }
    .print-card {
      background: #fff;
      border-radius: 20px;
      border: 1px solid #d1d5db;
      box-shadow: 0 20px 40px rgba(15, 23, 42, 0.06);
      padding: 28px 32px;
    }
    .header {
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      border-bottom: 2px solid #e5e7eb;
      padding-bottom: 18px;
      margin-bottom: 26px;
    }
    .header img {
      width: 72px;
      height: auto;
      margin-right: 18px;
    }
    .header-text h1,
    .header-text h2 {
      margin: 0;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.02em;
    }
    .header-text h1 {
      font-size: 20px;
    }
    .header-text h2 {
      font-size: 16px;
      margin-top: 4px;
      font-weight: 600;
    }
    .header-text p {
      margin: 8px 0 0;
      color: #555;
      font-size: 13px;
    }
    .content table {
      width: 100%;
      border-collapse: collapse;
    }
    .content td {
      padding: 10px 0;
      vertical-align: top;
      font-size: 15px;
    }
    .label {
      width: 30%;
      font-weight: 700;
      color: #111827;
    }
    .separator {
      width: 2%;
      text-align: center;
      color: #6b7280;
    }
    .value {
      width: 68%;
      color: #374151;
    }
    .value strong {
      color: #111827;
    }
    .summary-note {
      margin: 22px 0;
      padding: 14px 16px;
      background: #f3f4f6;
      border-radius: 14px;
      color: #374151;
      font-size: 14px;
    }
    .signature-section {
      display: flex;
      justify-content: flex-end;
      margin-top: 16px;
    }
    .signature-box {
      width: 240px;
      text-align: center;
      color: #374151;
    }
    .signature-image {
      width: 180px;
      height: auto;
      display: block;
      margin: 0 auto 8px;
    }
    .signature-title {
      margin-bottom: 8px;
      display: block;
      color: #6b7280;
      font-size: 14px;
    }
    .signature-space {
      height: 12px;
    }
    .signature-name {
      margin: 6px 0 0;
      font-weight: 700;
    }
    .print-actions {
      text-align: center;
      margin-top: 24px;
    }
    .print-actions button,
    .print-actions a {
      padding: 10px 20px;
      color: #fff;
      background: #2563eb;
      border-radius: 10px;
      text-decoration: none;
      border: none;
      font-size: 14px;
      cursor: pointer;
      display: inline-block;
      margin: 0 6px;
    }
    .print-actions a {
      background: #6b7280;
    }
    .print-actions button:hover,
    .print-actions a:hover {
      opacity: 0.92;
    }
    .note-box {
      margin-top: 28px;
      padding: 16px;
      border-radius: 16px;
      background: #f9fafb;
      border: 1px solid #e5e7eb;
      color: #4b5563;
      font-size: 14px;
    }
    @media print {
      body {
        background: #fff;
      }
      .print-wrapper {
        padding: 0;
      }
      .print-card {
        box-shadow: none;
        border: none;
      }
      .print-actions {
        display: none;
      }
    }
  </style>
</head>
<body>
  <div class="print-wrapper">
    <div class="print-card">
      <div class="header">
        <img src="https://jateng.kemenag.go.id/wp-content/uploads/2022/01/LogoKemenag_Normal_White-1536x1536.png" alt="Logo Kemenag">
        <div class="header-text">
          <h1>Penerimaan Murid Baru Madrasah</h1>
          <h2>MTs Negeri 2 Banyumas</h2>
          <p>Tahun Ajaran 2026/2027</p>
        </div>
      </div>

      <div class="content">
        <table>
          <tr>
            <td class="label">Nomor Pendaftaran</td>
            <td class="separator">:</td>
            <td class="value"><strong>{{ substr($murid->no_pendaftaran, -3) }}</strong></td>
          </tr>
          <tr>
            <td class="label">Nama Lengkap</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->nama_lengkap }}</td>
          </tr>
          <tr>
            <td class="label">NISN</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->nisn }}</td>
          </tr>
          <tr>
            <td class="label">Jenis Kelamin</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->jenis_kelamin }}</td>
          </tr>
          {{-- <tr>
            <td class="label">Tempat, Tanggal Lahir</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->tempat_lahir }}, {{ optional($murid->tanggal_lahir)->format('d M Y') }}</td>
          </tr> --}}
          <tr>
            <td class="label">Asal Madrasah/Sekolah</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->asal_sekolah ?? '—' }}</td>
          </tr>
          <tr>
            <td class="label">Alamat</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->alamat ?? '—' }}</td>
          </tr>
          {{-- <tr>
            <td class="label">Telepon</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->telepon ?? '—' }}</td>
          </tr>
          <tr>
            <td class="label">Status</td>
            <td class="separator">:</td>
            <td class="value">{{ $murid->status ?? 'Menunggu' }}</td>
          </tr> --}}
        </table>
      </div>

      {{-- @if ($murid->catatan)
        <div class="note-box">
          <strong>Catatan Admin:</strong>
          <p style="margin: 10px 0 0;">{{ $murid->catatan }}</p>
        </div>
      @endif --}}

      <div class="signature-section">
        <div class="signature-box">
          <span class="signature-title">Banyumas, {{ now()->format('d M Y') }}</span>
          <img src="{{ asset('images/ttd.png') }}" alt="Tanda Tangan" class="signature-image">
          <div class="signature-space"></div>
          <p class="signature-name">Panitia Pendaftaran</p>
        </div>
      </div>
    </div>

    <div class="print-actions">
      <button type="button" onclick="window.print()">Cetak Bukti Pendaftaran</button>
      <a href="{{ url()->previous() }}">Kembali</a>
    </div>
  </div>
</body>
</html>
