<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamMemberResource\Pages;
use App\Models\TeamMember;
use App\Models\TvProgram;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class TeamMemberResource extends Resource
{
    protected static ?string $model = TeamMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Tim & Interaksi';

    protected static ?string $navigationLabel = 'Presenter, Reporter & Narasumber';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Lengkap')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\Select::make('role')
                ->label('Peran')
                ->options([
                    'News Anchor' => 'News Anchor / Presenter',
                    'Host & Moderator' => 'Host & Moderator',
                    'Presenter Talkshow' => 'Presenter Talkshow',
                    'Reporter' => 'Reporter Lapangan',
                    'Sport Presenter & Reporter' => 'Sport Presenter & Reporter',
                    'Produser Dokumenter' => 'Produser Dokumenter',
                    'Narasumber Tetap' => 'Narasumber Tetap',
                    'Narasumber Dialog' => 'Narasumber Dialog',
                ])
                ->required(),

            Forms\Components\Select::make('tv_program_id')
                ->label('Nama Dialog / Program TV')
                ->relationship('tvProgram', 'name')
                ->preload()
                ->searchable()
                ->live()
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    if ($state && blank($get('department'))) {
                        $prog = TvProgram::query()->find($state);
                        if ($prog) {
                            $set('department', $prog->name);
                        }
                    }
                }),

            Forms\Components\TextInput::make('department')
                ->label('Keterangan Dialog / Divisi')
                ->placeholder('Contoh: Dialog Maluku & Dialog Publik')
                ->columnSpanFull(),

            Forms\Components\FileUpload::make('photo')
                ->label('Foto Profil')
                ->image()
                ->disk('public')
                ->directory('team')
                ->imageEditor()
                ->columnSpanFull(),

            Forms\Components\Textarea::make('bio')
                ->label('Biografi Singkat')
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\Toggle::make('is_featured')
                ->label('Tampilkan di Beranda')
                ->default(true),

            Forms\Components\Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('role')->label('Peran')->badge(),
                Tables\Columns\TextColumn::make('tvProgram.name')->label('Nama Dialog / Program')->badge()->color('info')->placeholder('—'),
                Tables\Columns\TextColumn::make('department')->label('Keterangan Dialog / Divisi')->searchable(),
                Tables\Columns\ToggleColumn::make('is_featured')->label('Beranda'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tv_program_id')
                    ->label('Nama Dialog / Program')
                    ->relationship('tvProgram', 'name'),
                Tables\Filters\SelectFilter::make('role')
                    ->label('Peran')
                    ->options([
                        'News Anchor' => 'News Anchor',
                        'Host & Moderator' => 'Host & Moderator',
                        'Presenter Talkshow' => 'Presenter Talkshow',
                        'Reporter' => 'Reporter',
                        'Sport Presenter & Reporter' => 'Sport Presenter & Reporter',
                        'Produser Dokumenter' => 'Produser Dokumenter',
                        'Narasumber Tetap' => 'Narasumber Tetap',
                        'Narasumber Dialog' => 'Narasumber Dialog',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTeamMembers::route('/'),
        ];
    }
}
