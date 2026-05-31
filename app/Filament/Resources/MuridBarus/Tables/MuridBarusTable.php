<?php

namespace App\Filament\Resources\MuridBarus\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MuridBarusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->nama_lengkap) . '&color=7F9CF5&background=EBF4FF')
                    ->size(42),

                TextColumn::make('no_pendaftaran')
                    ->label('No. Pendaftaran')
                    ->searchable()
                    ->sortable()
                    ->fontFamily('mono')
                    ->copyable()
                    ->copyMessage('No. pendaftaran disalin!')
                    ->badge()
                    ->color('secondary'),

                TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('nisn')
                    ->label('NISN')
                    ->searchable()
                    ->fontFamily('mono')
                    ->copyable()
                    ->copyMessage('NISN disalin!')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('jenis_kelamin')
                    ->label('JK')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Laki-laki' => 'info',
                        'Perempuan' => 'danger',
                        default     => 'gray',
                    }),

                TextColumn::make('kelas')
                    ->label('Kelas')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('tempat_lahir')
                    ->label('Tempat Lahir')
                    ->toggleable()
                    ->limit(20),

                TextColumn::make('tanggal_lahir')
                    ->label('Tgl. Lahir')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('agama')
                    ->label('Agama')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('telepon')
                    ->label('Telepon')
                    ->toggleable()
                    ->icon('heroicon-m-phone'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Diterima' => 'success',
                        'Ditolak'  => 'danger',
                        default    => 'warning',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tgl. Daftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ]),

                SelectFilter::make('kelas')
                    ->label('Kelas')
                    ->options([
                        'VII-A'  => 'VII-A',
                        'VII-B'  => 'VII-B',
                        'VII-C'  => 'VII-C',
                        'VII-D'  => 'VII-D',
                        'VIII-A' => 'VIII-A',
                        'VIII-B' => 'VIII-B',
                        'IX-A'   => 'IX-A',
                        'IX-B'   => 'IX-B',
                    ]),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'Pending'  => 'Pending',
                        'Diterima' => 'Diterima',
                        'Ditolak'  => 'Ditolak',
                    ]),

                SelectFilter::make('agama')
                    ->label('Agama')
                    ->options([
                        'Islam'    => 'Islam',
                        'Kristen'  => 'Kristen',
                        'Katolik'  => 'Katolik',
                        'Hindu'    => 'Hindu',
                        'Buddha'   => 'Buddha',
                        'Konghucu' => 'Konghucu',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('print')
                    ->label('Cetak')
                    ->icon('heroicon-o-printer')
                    ->url(fn ($record): string => route('murid-barus.print', [$record], false))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }
}
