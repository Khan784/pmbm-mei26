<?php

namespace App\Filament\Resources\MuridBarus\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MuridBaruForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Foto & Identitas Murid')
                    ->icon('heroicon-o-academic-cap')
                    ->schema([
                        FileUpload::make('foto')
                            ->label('Foto Murid')
                            ->image()
                            ->directory('murid-foto')
                            ->maxSize(2048)
                            ->imagePreviewHeight('200')
                            ->columnSpanFull(),

                        TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Masukkan nama lengkap'),

                        TextInput::make('nisn')
                            ->label('NISN')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(10)
                            ->minLength(10)
                            ->numeric()
                            ->placeholder('10 digit NISN'),

                        Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->required()
                            ->options([
                                'Laki-laki'  => 'Laki-laki',
                                'Perempuan'  => 'Perempuan',
                            ])
                            ->native(false),

                        Select::make('kelas')
                            ->label('Kelas yang Dituju')
                            ->required()
                            ->options([
                                'VII-A'  => 'VII-A',
                                'VII-B'  => 'VII-B',
                                'VII-C'  => 'VII-C',
                                'VII-D'  => 'VII-D',
                                'VIII-A' => 'VIII-A',
                                'VIII-B' => 'VIII-B',
                                'IX-A'   => 'IX-A',
                                'IX-B'   => 'IX-B',
                            ])
                            ->native(false),
                    ])
                    ->columns(2),

                Section::make('Data Diri')
                    ->icon('heroicon-o-identification')
                    ->schema([
                        TextInput::make('tempat_lahir')
                            ->label('Tempat Lahir')
                            ->required()
                            ->placeholder('Kota tempat lahir'),

                        DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->required()
                            ->maxDate(now()->subYears(5))
                            ->native(false),

                        Select::make('agama')
                            ->label('Agama')
                            ->options([
                                'Islam'    => 'Islam',
                                'Kristen'  => 'Kristen',
                                'Katolik'  => 'Katolik',
                                'Hindu'    => 'Hindu',
                                'Buddha'   => 'Buddha',
                                'Konghucu' => 'Konghucu',
                            ])
                            ->native(false),

                        TextInput::make('asal_sekolah')
                            ->label('Asal Sekolah')
                            ->placeholder('Nama sekolah asal'),

                        Textarea::make('alamat')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->rows(3)
                            ->placeholder('Jalan, No. Rumah, RT/RW, Desa/Kelurahan, Kecamatan, Kota')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Data Orang Tua / Wali')
                    ->icon('heroicon-o-users')
                    ->schema([
                        TextInput::make('nama_ayah')
                            ->label('Nama Ayah')
                            ->placeholder('Nama lengkap ayah'),

                        TextInput::make('nama_ibu')
                            ->label('Nama Ibu')
                            ->placeholder('Nama lengkap ibu'),

                        TextInput::make('pekerjaan_ortu')
                            ->label('Pekerjaan Orang Tua')
                            ->placeholder('Pekerjaan ayah/ibu'),

                        TextInput::make('telepon')
                            ->label('No. Telepon / WhatsApp')
                            ->required()
                            ->tel()
                            ->placeholder('08xxxxxxxxxx'),
                    ])
                    ->columns(2),

                Section::make('Status Pendaftaran')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'Pending'  => 'Pending',
                                'Diterima' => 'Diterima',
                                'Ditolak'  => 'Ditolak',
                            ])
                            ->default('Pending')
                            ->required()
                            ->native(false),

                        Textarea::make('catatan')
                            ->label('Catatan Admin')
                            ->placeholder('Catatan tambahan dari admin...')
                            ->rows(2),
                    ])
                    ->columns(2),
            ]);
    }
}
