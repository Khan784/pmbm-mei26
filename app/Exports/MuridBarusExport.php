<?php

namespace App\Exports;

use App\Models\MuridBaru;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MuridBarusExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection(): Collection
    {
        return MuridBaru::orderBy('created_at', 'asc')
            ->get([
                'no_pendaftaran',
                'nama_lengkap',
                'nisn',
                'jenis_kelamin',
                'kelas',
                'tempat_lahir',
                'tanggal_lahir',
                'agama',
                'asal_sekolah',
                'telepon',
                'status',
                'created_at',
            ])
            ->map(function (MuridBaru $murid) {
                return [
                    'No. Pendaftaran' => $murid->no_pendaftaran,
                    'Nama Lengkap'    => $murid->nama_lengkap,
                    'NISN'            => $murid->nisn,
                    'Jenis Kelamin'   => $murid->jenis_kelamin,
                    'Kelas'           => $murid->kelas,
                    'Tempat Lahir'    => $murid->tempat_lahir,
                    'Tanggal Lahir'   => $murid->tanggal_lahir?->format('d M Y'),
                    'Agama'           => $murid->agama ?? '-',
                    'Asal Sekolah'    => $murid->asal_sekolah ?? '-',
                    'Telepon'         => $murid->telepon,
                    'Status'          => $murid->status,
                    'Tanggal Daftar'  => $murid->created_at?->format('d M Y H:i'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No. Pendaftaran',
            'Nama Lengkap',
            'NISN',
            'Jenis Kelamin',
            'Kelas',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Agama',
            'Asal Sekolah',
            'Telepon',
            'Status',
            'Tanggal Daftar',
        ];
    }
}
