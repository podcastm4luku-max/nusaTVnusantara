@props([
    'title' => 'NUSA TV Indonesia — Media Digital Detik Ambon',
    'url' => null,
    'youtubeUrl' => 'https://www.youtube.com/@detikambon-q8l/streams',
])

@php
    $shareUrl = $url ?: url()->current();
    $encodedUrl = urlencode($shareUrl);
    $encodedText = urlencode($title . ' — NUSA TV Indonesia | ' . $shareUrl);
    $encodedTitle = urlencode($title . ' — NUSA TV Indonesia');
@endphp

<div class="mt-5 border-t border-white/10 pt-4"
    x-data="{
        copiedNotice: '',
        copyFor(label, openUrl = null) {
            const text = @js($title . ' — ' . $shareUrl);
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(label === 'Link' ? @js($shareUrl) : text).catch(() => {});
            }
            this.copiedNotice = label === 'Link'
                ? 'Link berhasil disalin!'
                : 'Teks & link disalin! Tempelkan di ' + label + '.';
            setTimeout(() => this.copiedNotice = '', 3500);
            if (openUrl) {
                window.open(openUrl, '_blank', 'noopener,noreferrer');
            }
        },
        nativeShare() {
            if (navigator.share) {
                navigator.share({ title: @js($title), url: @js($shareUrl) }).catch(() => {});
            } else {
                this.copyFor('Link');
            }
        }
    }">
    <div class="flex flex-wrap items-center gap-2">
        <span class="mr-1 text-[11px] font-extrabold tracking-wider text-slate-300 uppercase">Bagikan:</span>

        {{-- WhatsApp --}}
        <a href="https://wa.me/?text={{ $encodedText }}" target="_blank" rel="noopener noreferrer"
            class="inline-flex items-center gap-1.5 rounded-lg bg-[#25D366] px-2.5 py-1.5 text-[11px] font-bold text-white shadow-sm hover:brightness-110 transition">
            <span>WhatsApp</span>
        </a>

        {{-- Facebook --}}
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer"
            class="inline-flex items-center gap-1.5 rounded-lg bg-[#1877F2] px-2.5 py-1.5 text-[11px] font-bold text-white shadow-sm hover:brightness-110 transition">
            <span>Facebook</span>
        </a>

        {{-- YouTube --}}
        <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer"
            class="inline-flex items-center gap-1.5 rounded-lg bg-[#FF0000] px-2.5 py-1.5 text-[11px] font-bold text-white shadow-sm hover:brightness-110 transition">
            <span>YouTube</span>
        </a>

        {{-- Instagram --}}
        <button type="button" @click="copyFor('Instagram', 'https://www.instagram.com/')"
            class="inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-[#f58529] via-[#dd2a7b] to-[#8134af] px-2.5 py-1.5 text-[11px] font-bold text-white shadow-sm hover:brightness-110 transition">
            <span>Instagram</span>
        </button>

        {{-- Zoom --}}
        <button type="button" @click="copyFor('Zoom', 'https://zoom.us/')"
            class="inline-flex items-center gap-1.5 rounded-lg bg-[#2D8CFF] px-2.5 py-1.5 text-[11px] font-bold text-white shadow-sm hover:brightness-110 transition">
            <span>Zoom</span>
        </button>

        {{-- Telegram --}}
        <a href="https://t.me/share/url?url={{ $encodedUrl }}&text={{ $encodedTitle }}" target="_blank" rel="noopener noreferrer"
            class="inline-flex items-center gap-1.5 rounded-lg bg-[#0088cc] px-2.5 py-1.5 text-[11px] font-bold text-white shadow-sm hover:brightness-110 transition">
            <span>Telegram</span>
        </a>

        {{-- X / Twitter --}}
        <a href="https://twitter.com/intent/tweet?text={{ $encodedTitle }}&url={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer"
            class="inline-flex items-center gap-1.5 rounded-lg bg-slate-800 px-2.5 py-1.5 text-[11px] font-bold text-white border border-white/15 hover:bg-slate-700 transition">
            <span>X</span>
        </a>

        {{-- Salin Link --}}
        <button type="button" @click="copyFor('Link')"
            class="inline-flex items-center gap-1.5 rounded-lg border border-white/20 bg-white/10 px-2.5 py-1.5 text-[11px] font-bold text-white hover:bg-white/20 transition">
            <span>Salin Link</span>
        </button>

        {{-- Lainnya (Web Share) --}}
        <button type="button" @click="nativeShare()"
            class="inline-flex items-center gap-1.5 rounded-lg border border-amber-300/35 bg-amber-400/15 px-2.5 py-1.5 text-[11px] font-bold text-amber-300 hover:bg-amber-400/25 transition">
            <span>Lainnya</span>
        </button>
    </div>

    <p x-show="copiedNotice" x-cloak class="mt-2 text-xs font-semibold text-emerald-300" x-text="'✓ ' + copiedNotice"></p>
</div>
