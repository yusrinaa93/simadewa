<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NotulensiResource\Pages;
use App\Models\Notulensi;
use App\Models\Anggota;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class NotulensiResource extends Resource
{
    protected static ?string $model = Notulensi::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Notulensi';

    protected static ?string $modelLabel = 'Notulensi';

    protected static ?string $pluralModelLabel = 'Notulensi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('judul')
                    ->required()
                    ->maxLength(255)
                    ->label('Judul'),
                Forms\Components\DatePicker::make('tanggal_rapat')
                    ->required()
                    ->label('Tanggal Rapat'),
                Forms\Components\TextInput::make('waktu_rapat')
                    ->required()
                    ->type('time')
                    ->label('Waktu Rapat'),
                Forms\Components\TextInput::make('tempat')
                    ->required()
                    ->maxLength(255)
                    ->label('Tempat'),
                Forms\Components\Textarea::make('pembahasan')
                    ->required()
                    ->rows(6)
                    ->label('Pembahasan'),
                Forms\Components\Textarea::make('keputusan')
                    ->required()
                    ->rows(4)
                    ->label('Keputusan'),
                Forms\Components\Select::make('anggota_id')
                    ->relationship('anggota', 'nama')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Ditulis Oleh'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->searchable()
                    ->sortable()
                    ->label('Judul'),
                Tables\Columns\TextColumn::make('tanggal_rapat')
                    ->date()
                    ->sortable()
                    ->label('Tanggal Rapat'),
                Tables\Columns\TextColumn::make('waktu_rapat')
                    ->time()
                    ->label('Waktu'),
                Tables\Columns\TextColumn::make('tempat')
                    ->searchable()
                    ->label('Tempat'),
                Tables\Columns\TextColumn::make('anggota.nama')
                    ->sortable()
                    ->label('Ditulis Oleh'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Dibuat'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('anggota_id')
                    ->relationship('anggota', 'nama')
                    ->label('Ditulis Oleh'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNotulensis::route('/'),
            'create' => Pages\CreateNotulensi::route('/create'),
            'edit' => Pages\EditNotulensi::route('/{record}/edit'),
        ];
    }
}

