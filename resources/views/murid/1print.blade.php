<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran #{{ $murid->no_pendaftaran }}</title>
    <!-- Memuat Tailwind CSS via CDN khusus untuk print view -->
    <script src="https://jsdelivr.net"></script>
    <style>
        @media print {
            body { background-color: #fff; color: #000; }
            .no-print { display: none !important; }
            .print-border { border: 1px solid #e5e7eb !important; }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800 antialiased p-4 sm:p-8">

    <!-- Tombol Aksi (Disembunyikan saat dicetak) -->
    <div class="max-w-3xl mx-auto mb-6 flex justify-end gap-3 no-print">
        <button onclick="window.history.back()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
            Kembali
        </button>
        <button onclick="window.print()" class="px-4 py-2 text-sm font-medium text-white bg-custom-600 rounded-lg hover:bg-primary-700 bg-blue-600 cursor-pointer">
            Cetak Dokumen
        </button>
    </div>

    <!-- Area Bukti Pembayaran -->
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100 print-border">
        
        <!-- Header: Logo & Status -->
        <div class="flex justify-between items-start border-b border-gray-100 pb-6 mb-6">
            <div>
                <!-- Ganti dengan komponen logo Filament atau teks -->
                <div class="text-xl font-bold text-gray-900 tracking-tight">NAMA PERUSAHAAN</div>
                <p class="text-xs text-gray-500 mt-1 max-w-xs">
                    Jl. Jendral Sudirman No. 123, Jakarta, Indonesia<br>
                    support@perusahaan.com | +62 812-3456-789
                </p>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-200">
                    LUNAS
                </span>
                <p class="text-xs text-gray-500 mt-3">Nomor Resi</p>
                <p class="text-sm font-mono font-bold text-gray-950">{{ $murid->nama_lengkap }}</p>
            </div>
        </div>

        <!-- Info Transaksi -->
        <div class="grid grid-cols-2 gap-6 mb-8 text-sm">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Diterima Dari:</p>
                <p class="font-semibold text-gray-900">{{ $murid->nama_lengkap }}</p>
                <p class="text-gray-500 text-xs mt-1">{{ $murid->nama_lengkap }}</p>
                <p class="text-gray-500 text-xs">{{ $murid->nama_lengkap }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Rincian Tanggal:</p>
                <p class="text-gray-600">Tanggal Bayar: <span class="font-medium text-gray-900">{{ $murid->nama_lengkap }}</span></p>
                <p class="text-gray-600">Metode: <span class="font-medium text-gray-900">{{ $murid->nama_lengkap }}</span></p>
            </div>
        </div>

        <!-- Tabel Item / Deskripsi -->
        <div class="border border-gray-150 rounded-lg overflow-hidden mb-6">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-150 text-gray-600 font-medium">
                        <th class="p-3">Deskripsi Pembayaran</th>
                        <th class="p-3 text-center w-24">Jumlah</th>
                        <th class="p-3 text-right w-40">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    <!-- Contoh baris produk/layanan (Sesuaikan dengan relasi model Anda) -->
                    {{-- @foreach($record->items as $item)
                    <tr>
                        <td class="p-3">
                            <p class="font-medium text-gray-900">{{ $item->nama_produk }}</p>
                            <p class="text-xs text-gray-400">{{ $item->keterangan }}</p>
                        </td>
                        <td class="p-3 text-center">{{ $item->kuantitas }}</td>
                        <td class="p-3 text-right font-medium">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach --}}
                </tbody>
            </table>
        </div>

        <!-- Total Pembayaran -->
        <div class="flex justify-end mb-8">
            <div class="w-64 text-sm space-y-2">
                <div class="flex justify-between text-gray-500">
                    <span>Subtotal</span>
                    <span>Rp {{ $murid->nama_lengkap }}</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Pajak / Admin</span>
                    <span>Rp {{ $murid->nama_lengkap }}</span>
                </div>
                <div class="flex justify-between text-base font-bold text-gray-950 pt-2 border-t border-gray-100">
                    <span>Total Bayar</span>
                    <span class="text-blue-600">Rp {{ $murid->nama_lengkap }}</span>
                </div>
            </div>
        </div>

        <!-- Footer / Catatan -->
        <div class="border-t border-gray-100 pt-6 text-center text-xs text-gray-400 space-y-1">
            <p>Bukti pembayaran ini sah dan dihasilkan secara otomatis oleh sistem.</p>
            <p class="font-medium text-gray-500">Terima kasih atas pembayaran Anda!</p>
        </div>

    </div>

</body>
</html>