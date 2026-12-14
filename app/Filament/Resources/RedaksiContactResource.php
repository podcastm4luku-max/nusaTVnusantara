<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RedaksiContactResource\Pages;
use App\Models\RedaksiContact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RedaksiContactResource extends Resource
{
    protected static ?string $model = RedaksiContact::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Tim & Interaksi';

    protected static ?string $navigationLabel = 'Kontak & Studio Redaksi';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Header Halaman Kontak Redaksi')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('section_badge')
                        ->label('Label Atas')
                        ->default('Layanan Pemirsa & Redaksi')
                        ->required(),
                    Forms\Components\TextInput::make('page_title')
                        ->label('Judul Halaman')
                        ->default('Kontak Redaksi NUSA TV Indonesia')
                        ->required(),
                    Forms\Components\Textarea::make('page_description')
                        ->label('Deskripsi Pengantar')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Studio & Kantor Redaksi')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('studio_title')
                        ->label('Judul Kotak Info Studio')
                        ->default('Studio & Kantor Redaksi')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('studio_address')
                        ->label('Alamat Studio')
                        ->rows(2)
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('redaksi_email')
                        ->label('Email Redaksi')
                        ->email()
                        ->required(),
                    Forms\Components\TextInput::make('redaksi_phone')
                        ->label('Telepon Studio'),
                    Forms\Components\TextInput::make('redaksi_whatsapp')
                        ->label('WhatsApp Interaktif Siaran'),
                    Forms\Components\TextInput::make('broadcast_hours')
                        ->label('Jam Siaran')
                        ->default('24 Jam Nonstop • Waktu Indonesia Timur (WIT)')
                        ->required(),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Tampilkan di Halaman Kontak & Footer')
                        ->default(true),
                ]),

            Forms\Components\Section::make('Daftar Kru & Tim Redaksi (Nama & Foto)')
                ->description('Tambahkan nama-nama kru, jabatan, dan foto. Data ini otomatis tampil di halaman Kontak Redaksi website.')
                ->schema([
                    Forms\Components\Repeater::make('crew_members')
                        ->label('Nama-nama Kru & Foto')
                        ->addActionLabel('Tambah Kru')
                        ->collapsible()
                        ->reorderable()
                        ->columns(3)
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Lengkap Kru')
                                ->placeholder('Contoh: Andi Latupeirissa')
                                ->required(),
                            Forms\Components\TextInput::make('role')
                                ->label('Jabatan / Bagian')
                                ->placeholder('Contoh: Pimpinan Redaksi / Kameramen / Operator MCR')
                                ->default('Kru Redaksi'),
                            Forms\Components\FileUpload::make('photo')
                                ->label('Foto Kru')
                                ->image()
                                ->disk('public')
                                ->directory('crew')
                                ->imageEditor(),
                        ])
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('studio_title')->label('Studio')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('studio_address')->label('Alamat')->limit(38),
                Tables\Columns\TextColumn::make('redaksi_email')->label('Email'),
                Tables\Columns\TextColumn::make('redaksi_whatsapp')->label('WhatsApp'),
                Tables\Columns\TextColumn::make('crew_count')
                    ->label('Kru')
                    ->state(fn (RedaksiContact $record): string => count($record->crew_list) . ' orang')
                    ->badge()
                    ->color('info'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageRedaksiContacts::route('/'),
        ];
    }
}
