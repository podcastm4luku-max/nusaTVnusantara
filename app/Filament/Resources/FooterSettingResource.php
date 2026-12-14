<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FooterSettingResource\Pages;
use App\Models\FooterSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FooterSettingResource extends Resource
{
    protected static ?string $model = FooterSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3-bottom-left';

    protected static ?string $navigationGroup = 'Sistem & Pengaturan';

    protected static ?string $navigationLabel = 'Footer Website';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identitas & Deskripsi Footer')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('brand_title')
                        ->label('Judul Brand Footer')
                        ->default('NUSA TV INDONESIA')
                        ->required(),
                    Forms\Components\TextInput::make('brand_subtitle')
                        ->label('Subjudul Brand')
                        ->default('Media Digital Detik Ambon'),
                    Forms\Components\Textarea::make('description')
                        ->label('Deskripsi Singkat Portal')
                        ->rows(3)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('source_label')
                        ->label('Label Sumber Siaran (Kosongkan untuk menyembunyikan)')
                        ->placeholder('https://www.youtube.com/@detikambon.com')
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Kolom Program Unggulan & Navigasi')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('program_section_title')
                        ->label('Judul Kolom Program')
                        ->default('Program Unggulan'),
                    Forms\Components\Toggle::make('show_programs')
                        ->label('Tampilkan Daftar Program Unggulan')
                        ->default(true),
                    Forms\Components\TextInput::make('nav_section_title')
                        ->label('Judul Kolom Navigasi')
                        ->default('Navigasi')
                        ->columnSpanFull(),
                    Forms\Components\Repeater::make('nav_links')
                        ->label('Daftar Link Navigasi Footer (Bisa Tambah, Ubah, Hapus, Urutkan)')
                        ->addActionLabel('Tambah Link Navigasi')
                        ->default(FooterSetting::defaultNavLinks())
                        ->reorderable()
                        ->collapsible()
                        ->columns(3)
                        ->schema([
                            Forms\Components\TextInput::make('label')
                                ->label('Nama Menu')
                                ->required(),
                            Forms\Components\TextInput::make('url')
                                ->label('URL / Link')
                                ->placeholder('/live atau https://...')
                                ->required(),
                            Forms\Components\Toggle::make('is_highlight')
                                ->label('Warna Emas (Sorotan)')
                                ->default(false),
                        ])
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Studio, Redaksi & Hak Cipta')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('studio_section_title')
                        ->label('Judul Kolom Studio')
                        ->default('Studio & Redaksi Ambon')
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('studio_address')
                        ->label('Alamat Studio')
                        ->rows(2)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('redaksi_email')
                        ->label('Email Redaksi')
                        ->email(),
                    Forms\Components\TextInput::make('redaksi_phone')
                        ->label('Telepon Redaksi'),
                    Forms\Components\TextInput::make('redaksi_whatsapp')
                        ->label('WhatsApp Siaran'),
                    Forms\Components\TextInput::make('tagline')
                        ->label('Tagline Bawah Kanan')
                        ->default('INFORMASI • INSPIRASI • SUARA MALUKU'),
                    Forms\Components\TextInput::make('copyright_text')
                        ->label('Teks Hak Cipta (Copyright)')
                        ->placeholder('© 2026 NUSA TV Indonesia — Media Digital Detik Ambon. Seluruh hak cipta dilindungi.')
                        ->columnSpanFull(),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Aktif Ditampilkan di Website')
                        ->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('brand_title')->label('Brand Footer')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('source_label')->label('Sumber Siaran')->limit(35),
                Tables\Columns\TextColumn::make('redaksi_email')->label('Email'),
                Tables\Columns\TextColumn::make('tagline')->label('Tagline')->limit(32),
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
            'index' => Pages\ManageFooterSettings::route('/'),
        ];
    }
}
