<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\NewsArticleResource;
use App\Models\NewsArticle;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestNewsArticlesWidget extends BaseWidget
{
    protected static ?string $heading = 'Berita Terbaru (Terhubung Langsung ke Beranda NUSA TV)';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                NewsArticle::query()
                    ->with('category')
                    ->latest('published_at')
                    ->latest('id')
                    ->limit(8)
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Berita')
                    ->weight('bold')
                    ->limit(55)
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge(),
                Tables\Columns\IconColumn::make('is_headline')
                    ->label('Headline')
                    ->boolean(),
                Tables\Columns\IconColumn::make('has_video')
                    ->label('Video')
                    ->boolean()
                    ->trueIcon('heroicon-o-video-camera')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('info'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
                Tables\Columns\TextColumn::make('views')
                    ->label('Dibaca')
                    ->numeric(),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Tayang (WIT)')
                    ->dateTime('d M Y H:i', 'Asia/Jayapura'),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Ubah')
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn (NewsArticle $record): string => NewsArticleResource::getUrl('edit', ['record' => $record])),
                Tables\Actions\Action::make('view_public')
                    ->label('Lihat')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (NewsArticle $record): string => route('news.show', $record->slug))
                    ->openUrlInNewTab(),
            ])
            ->headerActions([
                Tables\Actions\Action::make('create_news')
                    ->label('Tambah Berita')
                    ->icon('heroicon-m-plus')
                    ->url(NewsArticleResource::getUrl('create')),
            ])
            ->paginated(false);
    }
}
