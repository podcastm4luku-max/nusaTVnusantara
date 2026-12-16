<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        x-data="{
            state: $wire.$entangle('{{ $getStatePath() }}'),
            uploading: false,
            progress: 0,
            statusText: '',
            errorText: '',
            fileName: '',
            maxBytes: 1073741824,
            chunkSize: 1024 * 1024,
            get previewUrl() {
                if (!this.state) return null;
                if (this.state.startsWith('http') || this.state.startsWith('/')) return this.state;
                return '/storage/' + this.state;
            },
            get isAudio() {
                const src = String(this.fileName || this.state || '').toLowerCase();
                return /\.(mp3|wav|m4a|aac|ogg)(\?.*)?$/.test(src);
            },
            formatBytes(bytes) {
                if (bytes >= 1073741824) return (bytes / 1073741824).toFixed(2) + ' GB';
                if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
                return Math.round(bytes / 1024) + ' KB';
            },
            async handleFile(event) {
                const file = event.target.files?.[0];
                if (!file) return;

                this.errorText = '';
                this.statusText = '';

                if (file.size > this.maxBytes) {
                    this.errorText = 'Ukuran file melebihi batas maksimal 1 GB (' + this.formatBytes(file.size) + ').';
                    event.target.value = '';
                    return;
                }

                const ext = file.name.split('.').pop()?.toLowerCase() || '';
                const allowed = ['mp4', 'webm', 'mov', 'mkv', 'ogv', 'm4v', 'mp3', 'wav', 'm4a', 'aac', 'ogg'];
                if (!allowed.includes(ext)) {
                    this.errorText = 'Format file tidak didukung. Gunakan MP4, WebM, MOV, MKV, OGV, atau MP3, WAV, M4A, AAC, OGG.';
                    event.target.value = '';
                    return;
                }

                this.uploading = true;
                this.progress = 0;
                this.fileName = file.name;

                const totalChunks = Math.ceil(file.size / this.chunkSize);
                const uploadId = 'vid_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);
                const csrfToken = document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '{{ csrf_token() }}';

                try {
                    for (let i = 0; i < totalChunks; i++) {
                        const start = i * this.chunkSize;
                        const end = Math.min(file.size, start + this.chunkSize);
                        const blob = file.slice(start, end);

                        const formData = new FormData();
                        formData.append('chunk', blob, file.name);
                        formData.append('upload_id', uploadId);
                        formData.append('chunk_index', String(i));
                        formData.append('total_chunks', String(totalChunks));
                        formData.append('file_name', file.name);
                        formData.append('file_size', String(file.size));
                        formData.append('directory', @js($directory ?? 'news-videos'));

                        const res = await fetch('{{ route('admin.upload-video-chunk') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: formData,
                        });

                        const json = await res.json().catch(() => ({}));
                        if (!res.ok || !json.ok) {
                            throw new Error(json.message || 'Gagal mengunggah bagian video ke-' + (i + 1));
                        }

                        this.progress = Math.round(((i + 1) / totalChunks) * 100);
                        this.statusText = 'Mengunggah ' + this.progress + '% (' + this.formatBytes(end) + ' / ' + this.formatBytes(file.size) + ')';

                        if (json.done && json.path) {
                            this.state = json.path;
                            this.statusText = 'Video berhasil diunggah (' + this.formatBytes(file.size) + ')';
                        }
                    }
                } catch (err) {
                    this.errorText = err.message || 'Terjadi kesalahan saat mengunggah video.';
                } finally {
                    this.uploading = false;
                    event.target.value = '';
                }
            },
            clearVideo() {
                this.state = null;
                this.fileName = '';
                this.statusText = '';
                this.errorText = '';
                this.progress = 0;
            }
        }"
        class="space-y-3"
    >
        {{-- Dropzone / Upload Trigger --}}
        <div x-show="!previewUrl && !uploading"
            class="relative flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 bg-gray-50/70 px-6 py-7 text-center transition hover:border-primary-500 dark:border-gray-600 dark:bg-gray-900/50">
            <svg class="h-9 w-9 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/>
            </svg>
            <p class="mt-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                {{ $uploadPrompt ?? 'Seret & Lepas video/audio di sini atau' }} <span class="font-bold text-primary-600 underline">Pilih File Media</span>
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                MP4, WebM, MOV, MKV, MP3, WAV, M4A • Kapasitas hingga 1 GB (Upload bertahap otomatis)
            </p>
            <input
                type="file"
                accept="video/mp4,video/webm,video/quicktime,video/x-matroska,video/ogg,audio/mpeg,audio/mp3,audio/wav,audio/ogg,audio/mp4,audio/aac,.mp4,.webm,.mov,.mkv,.ogv,.m4v,.mp3,.wav,.m4a,.aac,.ogg"
                @change="handleFile($event)"
                class="absolute inset-0 h-full w-full cursor-pointer opacity-0"
            />
        </div>

        {{-- Upload Progress Bar --}}
        <div x-show="uploading" x-cloak class="rounded-xl border border-primary-500/40 bg-primary-50/50 p-4 dark:bg-gray-900">
            <div class="flex items-center justify-between text-xs font-semibold text-gray-700 dark:text-gray-200">
                <span class="truncate" x-text="fileName"></span>
                <span x-text="progress + '%'"></span>
            </div>
            <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                <div class="h-full rounded-full bg-primary-600 transition-all duration-200" :style="'width: ' + progress + '%'"></div>
            </div>
            <p class="mt-1.5 text-xs text-gray-600 dark:text-gray-400" x-text="statusText"></p>
        </div>

        {{-- Media Preview Box (Once Uploaded / Existing) --}}
        <div x-show="previewUrl && !uploading" x-cloak class="overflow-hidden rounded-xl border border-gray-300 bg-black shadow-sm dark:border-gray-700" style="background:#020617;border:1px solid #334155;">
            <div class="flex items-center justify-between px-3.5 py-2 text-xs text-white" style="background:#0f172a;color:#ffffff;">
                <span class="truncate font-semibold" x-text="(isAudio ? '🎵 ' : '🎬 ') + (fileName || state)"></span>
                <div class="flex items-center gap-2 shrink-0">
                    <label class="cursor-pointer rounded px-2.5 py-1 text-[11px] font-bold" style="background:#334155;color:#ffffff;">
                        Ganti File
                        <input
                            type="file"
                            accept="video/mp4,video/webm,video/quicktime,video/x-matroska,video/ogg,audio/mpeg,audio/mp3,audio/wav,audio/ogg,audio/mp4,audio/aac,.mp4,.webm,.mov,.mkv,.ogv,.m4v,.mp3,.wav,.m4a,.aac,.ogg"
                            @change="handleFile($event)"
                            class="hidden"
                        />
                    </label>
                    <button type="button" @click="clearVideo()"
                        class="rounded px-2.5 py-1 text-[11px] font-bold text-white" style="background:#e11d48;color:#ffffff;">
                        Hapus
                    </button>
                </div>
            </div>
            <template x-if="isAudio">
                <div style="padding:20px;background:radial-gradient(circle at top,#172554,#020617);display:flex;flex-direction:column;gap:10px;align-items:center;">
                    <div style="font-size:12px;font-weight:700;color:#7dd3fc;">AUDIO SIARAN SIAP DIPUTAR (MP3 / AUDIO)</div>
                    <audio controls preload="metadata" :src="previewUrl" style="width:100%;max-width:520px;"></audio>
                </div>
            </template>
            <template x-if="!isAudio">
                <video controls preload="metadata" :src="previewUrl" class="aspect-video w-full bg-black object-contain"></video>
            </template>
            <div x-show="statusText" class="px-3.5 py-1.5 text-xs font-semibold" style="background:#064e3b;color:#6ee7b7;" x-text="'✓ ' + statusText"></div>
        </div>

        {{-- Error Alert --}}
        <p x-show="errorText" x-cloak class="text-xs font-semibold text-danger-600 dark:text-danger-400" x-text="errorText"></p>
    </div>
</x-dynamic-component>
