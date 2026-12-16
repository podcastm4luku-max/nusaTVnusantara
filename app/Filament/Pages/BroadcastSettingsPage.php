<?php

namespace App\Filament\Pages;

use App\Models\BroadcastSetting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class BroadcastSettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Sistem & Pengaturan';

    protected static ?string $navigationLabel = 'Pengaturan Stasiun & Live';

    protected static ?string $title = 'Pengaturan Stasiun TV, Live Streaming & VPS SRT';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.broadcast-settings-page';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'station_name', 'station_subtitle', 'station_tagline',
            'live_stream_url', 'live_stream_source_label', 'live_stream_key', 'live_hls_url', 'nginx_rtmp_endpoint',
            'vps_srt_host', 'vps_srt_port', 'vps_srt_latency_ms', 'vps_srt_passphrase',
            'studio_address', 'redaksi_email', 'redaksi_phone', 'redaksi_whatsapp',
            'production_room_password',
            'video_ai_provider', 'aiport_api_key', 'aiport_video_model', 'aiport_video_resolution',
            'fal_api_key', 'fal_presenter_model', 'fal_video_model',
        ];

        $values = [];
        foreach ($keys as $key) {
            $default = match ($key) {
                'production_room_password' => 'produksi2026',
                'video_ai_provider' => (string) config('services.video_ai.provider', 'auto'),
                'aiport_api_key' => (string) config('services.aiport.key', ''),
                'aiport_video_model' => (string) config('services.aiport.model', 'minimax-h3-enhanced-img2video'),
                'aiport_video_resolution' => (string) config('services.aiport.resolution', '720p'),
                'fal_api_key' => (string) config('services.fal.key', ''),
                'fal_presenter_model' => (string) config('services.fal.presenter_model', 'fal-ai/kling-video/ai-avatar/v2/standard'),
                'fal_video_model' => (string) config('services.fal.video_model', 'fal-ai/kling-video/v1.6/standard/image-to-video'),
                default => '',
            };
            $values[$key] = BroadcastSetting::getValue($key, $default);
        }

        $this->form->fill($values);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Stasiun Televisi')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('station_name')
                            ->label('Nama Stasiun TV')
                            ->required(),
                        Forms\Components\TextInput::make('station_subtitle')
                            ->label('Sub-identitas Media')
                            ->required(),
                        Forms\Components\TextInput::make('station_tagline')
                            ->label('Tagline Resmi')
                            ->required(),
                    ]),

                Forms\Components\Section::make('Integrasi Live Streaming (live.detikambon.com)')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('live_stream_key')
                            ->label('Stream Key Channel Aktif')
                            ->placeholder('ch1-live-2026')
                            ->helperText('Sesuai Stream Key pada Live Studio (contoh: ch1-live-2026).'),
                        Forms\Components\TextInput::make('live_stream_source_label')
                            ->label('Label Sumber Siaran'),
                        Forms\Components\TextInput::make('live_hls_url')
                            ->label('URL HLS (.m3u8) Siaran Langsung')
                            ->url()
                            ->helperText('Default: https://stream.detikambon.com/hls/live/ch1-live-2026.m3u8'),
                        Forms\Components\TextInput::make('live_stream_url')
                            ->label('Link Tonton Penonton (Tanpa Login)')
                            ->url()
                            ->required()
                            ->helperText('Default: https://live.detikambon.com/watch.html?stream=ch1-live-2026'),
                        Forms\Components\TextInput::make('nginx_rtmp_endpoint')
                            ->label('RTMP Server URL (untuk OBS / vMix)')
                            ->helperText('Contoh: rtmp://127.0.0.1:1935/live')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Konfigurasi VPS Auto Playout (SRT Listener → vMix Caller)')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('vps_srt_host')
                            ->label('IP / Host VPS Auto Playout'),
                        Forms\Components\TextInput::make('vps_srt_port')
                            ->label('Port UDP SRT')
                            ->numeric(),
                        Forms\Components\TextInput::make('vps_srt_latency_ms')
                            ->label('Latency SRT (ms)')
                            ->numeric(),
                        Forms\Components\TextInput::make('vps_srt_passphrase')
                            ->label('Passphrase Enkripsi SRT')
                            ->password()
                            ->revealable()
                            ->extraInputAttributes(['autocomplete' => 'new-password']),
                    ]),

                Forms\Components\Section::make('Informasi Redaksi & Studio Ambon')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('studio_address')
                            ->label('Alamat Studio & Redaksi')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('redaksi_email')
                            ->label('Email Redaksi')
                            ->email(),
                        Forms\Components\TextInput::make('redaksi_phone')
                            ->label('Telepon Redaksi'),
                        Forms\Components\TextInput::make('redaksi_whatsapp')
                            ->label('WhatsApp Interaktif Siaran'),
                    ]),

                Forms\Components\Section::make('Keamanan & Integrasi API Video AI (Ruang Produksi)')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('production_room_password')
                            ->label('Password Login Menu Ruang Produksi')
                            ->required()
                            ->extraInputAttributes(['autocomplete' => 'off'])
                            ->helperText('Password ini diminta setiap kali pengunjung membuka menu Ruang Produksi pada navbar utama (default: produksi2026).'),
                        Forms\Components\Select::make('video_ai_provider')
                            ->label('Provider Video AI Aktif')
                            ->options([
                                'auto' => 'Otomatis (Prioritaskan AIport jika diisi, lalu fal.ai)',
                                'aiport' => 'AIport (aiport.id — Top Up QRIS / OVO)',
                                'fal' => 'fal.ai (Queue API USD)',
                            ])
                            ->default('auto')
                            ->required()
                            ->helperText('Pilih AIport untuk memakai API Key dari aiport.id dengan dukungan durasi 4–15 detik.'),
                        Forms\Components\TextInput::make('aiport_api_key')
                            ->label('API Key AIport (AIPORT_API_KEY)')
                            ->password()
                            ->revealable()
                            ->extraInputAttributes(['autocomplete' => 'new-password'])
                            ->helperText('Ambil dari menu API keys di aiport.id, atau atur via CLI: php artisan nusatv:video-ai --provider=aiport --aiport-key="KEY_ANDA" --test'),
                        Forms\Components\TextInput::make('aiport_video_model')
                            ->label('Model Video AIport (Image to Video)')
                            ->placeholder('minimax-h3-enhanced-img2video')
                            ->helperText('Default: minimax-h3-enhanced-img2video (otomatis menghasilkan video + audio, durasi 4–15 detik).'),
                        Forms\Components\Select::make('aiport_video_resolution')
                            ->label('Resolusi Video AIport')
                            ->options([
                                '720p' => '720p (HD — Rekomendasi Siaran & Hemat)',
                                '1080p' => '1080p (Full HD)',
                                '480p' => '480p (Cepat & Hemat)',
                            ])
                            ->default('720p'),
                        Forms\Components\TextInput::make('fal_api_key')
                            ->label('API Key fal.ai (FAL_KEY — Opsional)')
                            ->password()
                            ->revealable()
                            ->extraInputAttributes(['autocomplete' => 'new-password'])
                            ->helperText('Cadangan jika menggunakan provider fal.ai.'),
                        Forms\Components\TextInput::make('fal_presenter_model')
                            ->label('Model Presenter Lip-Sync (fal.ai)')
                            ->placeholder('fal-ai/kling-video/ai-avatar/v2/standard')
                            ->helperText('Contoh: fal-ai/kling-video/ai-avatar/v2/standard atau fal-ai/kling-video/ai-avatar/v2/pro'),
                        Forms\Components\TextInput::make('fal_video_model')
                            ->label('Model Foto ke Video Sinematik (fal.ai)')
                            ->placeholder('fal-ai/kling-video/v1.6/standard/image-to-video')
                            ->helperText('Contoh: fal-ai/kling-video/v1.6/standard/image-to-video atau fal-ai/kling-video/v3/standard/image-to-video'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            BroadcastSetting::setValue($key, trim((string) ($value ?? '')), 'settings');
        }

        Notification::make()
            ->title('Pengaturan Stasiun & Live Streaming berhasil disimpan')
            ->success()
            ->send();
    }
}
