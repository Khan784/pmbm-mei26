<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pembayaran</title>
    <style>
        /* CSS ini dioptimalkan untuk cetak atau PDF */
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            font-size: 16px;
            background: #fff;
        }
        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }
        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }
        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }
        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }
        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }
        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
        }
        .invoice-box table tr.total td {
            border-top: 2px solid #eee;
            font-weight: bold;
        }
        .badge-success {
            background-color: #28a745;
            color: #fff;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }
        /* Sembunyikan tombol saat dicetak */
        .print-btn {
            text-align: center;
            margin-top: 20px;
        }
        .print-btn button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .print-btn button:hover {
            background-color: #0056b3;
        }

        /* Media Query untuk Cetak */
        @media print {
            .print-btn {
                display: none;
            }
            .kwitansi-container {
                border: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table>
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                <h2>Nama Perusahaan</h2>
                                Email: info@perusahaan.com<br>
                                Telepon: (021) 123456
                            </td>
                            <td>
                                <strong>Bukti Daftar</strong><br>
                                No: #{{ $murid->no_pendaftaran }}<br>
                                Tanggal: {{ $murid->nama_lengkap }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                <strong>Ditagihkan Kepada:</strong><br>
                                {{ $murid->nama_lengkap }}<br>
                                {{ $murid->email }}
                            </td>
                            <td>
                                <strong>Metode Pembayaran:</strong><br>
                                Transfer Bank (BCA)<br>
                                Status: <span class="badge-success">Lunas</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="heading">
                <td>Item Pembayaran</td>
                <td>Harga</td>
            </tr>

            <tr class="item">
                <td>{{ $murid->nama_lengkap }}</td>
                <td>Rp {{ $murid->nama_lengkap }}</td>
            </tr>

            <tr class="total">
                <td></td>
                <td>Total: Rp {{ $murid->nama_lengkap }}</td>
            </tr>
        </table>

        <!-- Bagian Tanda Tangan & Nama (Letakkan di bawah Total Pembayaran) -->
<div class="flex justify-end mt-12 mb-8 text-sm">
    <div class="text-center w-64">
        <p class="text-gray-500 mb-2">Hormat Kami,</p>
        
        <!-- Kontainer Tanda Tangan Bergerak Bebas -->
        <div class="relative h-20 flex items-center justify-center">
            <!-- Gambar Tanda Tangan (Gunakan file PNG transparan) -->
            <img src="{{ asset('images/tanda-tangan.png') }}" 
                 alt="Tanda Tangan" 
                 class="absolute max-h-24 object-contain mix-blend-multiply pointer-events-none z-10 bottom-[-10px]">
        </div>

        <!-- Nama Penandatangan -->
        <p class="font-bold text-gray-900 border-b border-gray-400 pb-1 inline-block min-w-[160px]">
            {{  $murid->nama_lengkap ?? 'Nama Kasir / Admin' }}
        </p>
        <p class="text-xs text-gray-400 mt-1">{{ $murid->nama_lengkap  ?? 'Finance Officer' }}</p>
    </div>
</div>

    </div>
    
</body>
    <div class="print-btn">
        <button onclick="window.print()">Cetak / Print Bukti DAFTAR</button>
    </div>
</html>
