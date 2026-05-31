<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MuridBaru extends Model
{
    use HasFactory;

    protected $table = 'murid_barus';

    protected $fillable = [
        'nama_lengkap',
        'nisn',
        'jenis_kelamin',
        'kelas',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'asal_sekolah',
        'alamat',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ortu',
        'telepon',
        'foto',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (MuridBaru $model) {
            if ($model->no_pendaftaran) {
                return;
            }

            $today = now()->format('Ymd');
            $last = static::where('no_pendaftaran', 'like', "PDT-{$today}-%")
                ->orderBy('no_pendaftaran', 'desc')
                ->value('no_pendaftaran');

            $sequence = 1;
            if ($last && preg_match('/-(\d{4})$/', $last, $matches)) {
                $sequence = intval($matches[1]) + 1;
            }

            $model->no_pendaftaran = sprintf('PDT-%s-%04d', $today, $sequence);
        });
    }

    public function getUmurAttribute(): int
    {
        return $this->tanggal_lahir->diffInYears(now());
    }

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', $this->nama_lengkap);
        $initials = strtoupper($parts[0][0] ?? '');
        if (isset($parts[1])) {
            $initials .= strtoupper($parts[1][0]);
        }
        return $initials;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'Diterima' => 'success',
            'Ditolak'  => 'danger',
            default    => 'warning',
        };
    }
}
