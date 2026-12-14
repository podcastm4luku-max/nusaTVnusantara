<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationGroup = 'Tim & Interaksi';

    protected static ?string $navigationLabel = 'Pesan Kontak Redaksi';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Nama Lengkap')->required(),
            Forms\Components\TextInput::make('email')->email()->required(),
            Forms\Components\TextInput::make('phone')->label('Nomor Telepon / WhatsApp'),
            Forms\Components\TextInput::make('subject')->label('Perihal / Subjek')->required(),
            Forms\Components\Textarea::make('message')->label('Pesan Lengkap')->rows(5)->required()->columnSpanFull(),
            Forms\Components\Toggle::make('is_read')->label('Sudah Dibaca')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('Tanggal')->dateTime('d M Y H:i', 'Asia/Jayapura'),
                Tables\Columns\TextColumn::make('name')->label('Pengirim')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('phone')->label('Telepon / WA'),
                Tables\Columns\TextColumn::make('subject')->label('Subjek')->searchable(),
                Tables\Columns\ToggleColumn::make('is_read')->label('Dibaca'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageContactMessages::route('/'),
        ];
    }
}
