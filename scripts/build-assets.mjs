import { execSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { mkdirSync, readdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { resolve } from 'node:path';

const buildDir = resolve('public/build');
const assetsDir = resolve(buildDir, 'assets');
mkdirSync(assetsDir, { recursive: true });

// Remove previously hashed assets before rebuilding
for (const f of readdirSync(assetsDir)) {
    if (/^app(-[a-f0-9]+)?\.(css|js)$/.test(f)) {
        rmSync(resolve(assetsDir, f), { force: true });
    }
}

// 1. Compile Tailwind CSS (pure JS, compatible with Windows Smart App Control)
console.log('Compiling Tailwind CSS...');
const tempCssPath = resolve(assetsDir, 'app.css');
execSync('npx tailwindcss -i resources/css/app.css -o public/build/assets/app.css --minify', {
    stdio: 'inherit',
});
const cssBytes = readFileSync(tempCssPath);
const cssHash = createHash('sha256').update(cssBytes).digest('hex').slice(0, 8);
const cssFileName = `app-${cssHash}.css`;
writeFileSync(resolve(assetsDir, cssFileName), cssBytes);
rmSync(tempCssPath, { force: true });

// 2. Bundle local Alpine.js + WIT Clock helper
console.log('Bundling Alpine.js & broadcast helpers...');
const alpineSrc = readFileSync(resolve('node_modules/alpinejs/dist/cdn.min.js'), 'utf8');
const witClockHelper = `
window.witClock = function () {
    return {
        time: '',
        date: '',
        init() {
            this.update();
            setInterval(() => this.update(), 1000);
        },
        update() {
            const now = new Date();
            this.time = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jayapura',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).format(now).replace(/\\./g, ':') + ' WIT';

            this.date = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jayapura',
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
            }).format(now);
        },
    };
};

// Live HLS + Scheduled Auto-Playout Video Player for NUSA TV Indonesia
window.nusaLivePlayer = function (config) {
    const initialPlayout = config.currentPlayout || null;
    const initialNext = config.nextPlayout || null;
    const initialStatus = config.playoutStatus || 'PLAY';
    const canAutoPlayPlayout = Boolean(
        initialPlayout &&
        initialPlayout.has_video &&
        initialStatus !== 'PAUSED' &&
        initialStatus !== 'EMERGENCY LIVE'
    );
    const hasUpcomingPlayoutVideo = Boolean(initialNext && initialNext.has_video);

    return {
        hlsUrl: config.hlsUrl || '',
        watchUrl: config.watchUrl || '',
        streamKey: config.streamKey || 'ch1-live-2026',
        hasNewsVideo: Boolean(config.hasNewsVideo),
        encoderOnline: Boolean(config.encoderOnline),
        tvFullscreen: Boolean(config.tvFullscreen),
        playoutStatus: initialStatus,
        currentPlayout: initialPlayout,
        nextPlayout: initialNext,
        activePlayoutItemId: canAutoPlayPlayout ? initialPlayout.id : null,
        activePlayoutVideoUrl: canAutoPlayPlayout ? initialPlayout.video_url : '',
        activePlayoutVideoType: canAutoPlayPlayout ? initialPlayout.video_type : null,
        activePlayoutEmbedUrl: canAutoPlayPlayout && (initialPlayout.video_type === 'youtube' || initialPlayout.video_type === 'iframe')
            ? initialPlayout.video_url
            : '',
        pendingSeekItemId: canAutoPlayPlayout ? initialPlayout.id : null,
        playerMode: canAutoPlayPlayout
            ? 'playout_video'
            : (hasUpcomingPlayoutVideo ? 'poster' : (config.hasNewsVideo ? 'news_video' : 'poster')),
        manualOverride: false,
        isMuted: !Boolean(config.tvFullscreen),
        streamOnline: false,
        checking: false,
        syncing: false,
        hlsInstance: null,
        playoutHlsInstance: null,
        pollTimer: null,
        schedulePollTimer: null,
        tickTimer: null,
        countdownText: '',
        remainingText: '',

        init() {
            this.updateTimersText();

            if (this.playerMode === 'playout_video' && this.currentPlayout) {
                this.$nextTick(() => this.mountPlayoutVideo(this.currentPlayout, true));
            }

            this.checkAndAttachHls();
            this.pollTimer = setInterval(() => {
                if (!this.streamOnline) {
                    this.checkAndAttachHls();
                }
            }, 15000);

            // Sync with scheduled playout every 5 seconds for exact WIT broadcast transitions
            this.schedulePollTimer = setInterval(() => {
                this.syncPlayoutSchedule();
            }, 5000);

            // 1-second local countdown & exact transition trigger
            this.tickTimer = setInterval(() => {
                let triggerSync = false;
                if (this.currentPlayout && typeof this.currentPlayout.remaining_seconds === 'number') {
                    if (this.currentPlayout.remaining_seconds > 0) {
                        this.currentPlayout.remaining_seconds -= 1;
                        this.currentPlayout.elapsed_seconds = (this.currentPlayout.elapsed_seconds || 0) + 1;
                        if (this.currentPlayout.remaining_seconds === 0) {
                            triggerSync = true;
                        }
                    }
                }
                if (this.nextPlayout && typeof this.nextPlayout.starts_in_seconds === 'number') {
                    if (this.nextPlayout.starts_in_seconds > 0) {
                        this.nextPlayout.starts_in_seconds -= 1;
                        if (this.nextPlayout.starts_in_seconds === 0) {
                            triggerSync = true;
                        }
                    }
                }
                this.updateTimersText();
                if (triggerSync) {
                    this.syncPlayoutSchedule();
                }
            }, 1000);
        },

        formatDuration(totalSec) {
            const s = Math.max(0, Math.floor(Number(totalSec || 0)));
            const h = Math.floor(s / 3600);
            const m = Math.floor((s % 3600) / 60);
            const sec = s % 60;
            const pad = (n) => String(n).padStart(2, '0');
            return h > 0 ? pad(h) + ':' + pad(m) + ':' + pad(sec) : pad(m) + ':' + pad(sec);
        },

        updateTimersText() {
            this.countdownText = this.nextPlayout && typeof this.nextPlayout.starts_in_seconds === 'number'
                ? this.formatDuration(this.nextPlayout.starts_in_seconds)
                : '';
            this.remainingText = this.currentPlayout && typeof this.currentPlayout.remaining_seconds === 'number'
                ? this.formatDuration(this.currentPlayout.remaining_seconds)
                : '';
        },

        destroyHls() {
            if (this.hlsInstance) {
                try { this.hlsInstance.destroy(); } catch (e) {}
                this.hlsInstance = null;
            }
        },

        destroyPlayoutHls() {
            if (this.playoutHlsInstance) {
                try { this.playoutHlsInstance.destroy(); } catch (e) {}
                this.playoutHlsInstance = null;
            }
        },

        async syncPlayoutSchedule() {
            if (this.syncing) return;
            this.syncing = true;
            try {
                const res = await fetch('/api/broadcast/live-status', { cache: 'no-store' });
                if (!res.ok) return;
                const data = await res.json();

                this.playoutStatus = data.playout_status || 'PLAY';
                this.encoderOnline = Boolean(data.encoder_online);
                this.currentPlayout = data.current_playout_item || null;
                this.nextPlayout = data.next_playout_item || null;
                this.updateTimersText();

                const playoutAllowed = Boolean(
                    this.currentPlayout &&
                    this.currentPlayout.has_video &&
                    this.playoutStatus !== 'PAUSED' &&
                    !data.emergency_live
                );

                if (this.manualOverride) {
                    return;
                }

                if (this.streamOnline) {
                    return;
                }

                if (playoutAllowed) {
                    const itemChanged =
                        this.playerMode !== 'playout_video' ||
                        this.activePlayoutItemId !== this.currentPlayout.id ||
                        this.activePlayoutVideoUrl !== this.currentPlayout.video_url;

                    if (itemChanged) {
                        this.playerMode = 'playout_video';
                        this.$nextTick(() => this.mountPlayoutVideo(this.currentPlayout, true));
                    }
                } else if (this.playerMode === 'playout_video') {
                    this.destroyPlayoutHls();
                    this.activePlayoutItemId = null;
                    this.activePlayoutVideoUrl = '';
                    this.activePlayoutVideoType = null;
                    this.activePlayoutEmbedUrl = '';
                    this.playerMode = (this.nextPlayout && this.nextPlayout.has_video)
                        ? 'poster'
                        : (this.hasNewsVideo ? 'news_video' : 'poster');
                }
            } catch (err) {
                // Keep current playback resilient on transient network errors
            } finally {
                this.syncing = false;
            }
        },

        buildEmbedUrl(item) {
            if (!item || !item.video_url) return '';
            let url = item.video_url;
            if (item.video_type === 'youtube' && !url.includes('embed/live_stream')) {
                const elapsed = Math.max(0, Math.floor(Number(item.elapsed_seconds || 0)));
                const sep = url.includes('?') ? '&' : '?';
                if (elapsed > 2 && !url.includes('start=')) {
                    url = url + sep + 'start=' + elapsed;
                }
            }
            return url;
        },

        getActiveMediaEl() {
            return this.$refs.playoutVideoEl
                || this.$refs.playoutAudioEl
                || this.$refs.playoutHlsEl
                || this.$refs.hlsVideo
                || null;
        },

        onPlayoutMediaLoaded(el) {
            if (!el || !this.currentPlayout) return;
            if (this.pendingSeekItemId === this.currentPlayout.id) {
                this.pendingSeekItemId = null;
                const elapsed = Math.max(0, Number(this.currentPlayout.elapsed_seconds || 0));
                const dur = el.duration;
                if (Number.isFinite(dur) && dur > 1) {
                    let targetTime = 0;
                    if (elapsed < dur - 1) {
                        targetTime = elapsed;
                    } else if (this.currentPlayout.is_loop) {
                        targetTime = elapsed % dur;
                    }
                    if (targetTime > 0.5) {
                        try { el.currentTime = targetTime; } catch (e) {}
                    }
                }
            }
            this.tryPlayMediaEl(el);
        },

        onPlayoutMediaCanPlay(el) {
            if (!el) return;
            if (el.paused) {
                this.tryPlayMediaEl(el);
            }
        },

        tryPlayMediaEl(el) {
            if (!el) return;
            el.muted = this.isMuted;
            const p = el.play();
            if (p && typeof p.catch === 'function') {
                p.catch(() => {
                    el.muted = true;
                    this.isMuted = true;
                    el.play().catch(() => {});
                });
            }
        },

        mountPlayoutVideo(item, seekToSchedule = true) {
            if (!item || !item.video_url) return;
            this.destroyPlayoutHls();

            const prevUrl = this.activePlayoutVideoUrl;
            const prevType = this.activePlayoutVideoType;

            this.activePlayoutItemId = item.id;
            this.activePlayoutVideoUrl = item.video_url;
            this.activePlayoutVideoType = item.video_type || 'mp4';
            this.pendingSeekItemId = seekToSchedule ? item.id : null;

            if (this.activePlayoutVideoType === 'youtube' || this.activePlayoutVideoType === 'iframe') {
                this.activePlayoutEmbedUrl = this.buildEmbedUrl(item);
                return;
            }

            this.activePlayoutEmbedUrl = '';

            const attachHlsOrReload = () => {
                if (this.activePlayoutVideoType === 'hls') {
                    const video = this.$refs.playoutHlsEl;
                    if (!video) return;
                    if (window.Hls && window.Hls.isSupported()) {
                        const hls = new window.Hls({ lowLatencyMode: true, maxBufferLength: 15 });
                        hls.loadSource(item.video_url);
                        hls.attachMedia(video);
                        hls.on(window.Hls.Events.MANIFEST_PARSED, () => this.tryPlayMediaEl(video));
                        this.playoutHlsInstance = hls;
                    } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                        video.src = item.video_url;
                        this.tryPlayMediaEl(video);
                    }
                    return;
                }

                const el = this.activePlayoutVideoType === 'audio'
                    ? this.$refs.playoutAudioEl
                    : this.$refs.playoutVideoEl;
                if (!el) return;

                if (prevType === this.activePlayoutVideoType && prevUrl !== item.video_url) {
                    el.src = item.video_url;
                    el.load();
                } else if (el.readyState >= 1) {
                    this.onPlayoutMediaLoaded(el);
                }
            };

            this.$nextTick(() => {
                attachHlsOrReload();
                // Double-tick safety net in case nested templates just finished mounting
                setTimeout(attachHlsOrReload, 80);
            });
        },

        onPlayoutVideoEnded() {
            const prevId = this.activePlayoutItemId;
            this.syncPlayoutSchedule().then(() => {
                if (
                    this.playerMode === 'playout_video' &&
                    this.currentPlayout &&
                    this.currentPlayout.id === prevId &&
                    this.currentPlayout.is_loop &&
                    this.playoutStatus !== 'PAUSED'
                ) {
                    const el = this.getActiveMediaEl();
                    if (el) {
                        try { el.currentTime = 0; } catch (e) {}
                        this.tryPlayMediaEl(el);
                    }
                }
            });
        },

        handleTvTap() {
            const el = this.getActiveMediaEl();
            if (el) {
                this.isMuted = false;
                el.muted = false;
                el.volume = 1;
                el.play().catch(() => {});
            }
        },

        toggleTvFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.().catch(() => {});
            } else {
                document.exitFullscreen?.().catch(() => {});
            }
        },

        unmutePlayout() {
            this.isMuted = false;
            const el = this.getActiveMediaEl();
            if (el) {
                el.muted = false;
                el.volume = 1;
                el.play().catch(() => {});
            }
        },

        switchToPlayout() {
            this.manualOverride = false;
            if (this.currentPlayout && this.currentPlayout.has_video && this.playoutStatus !== 'PAUSED') {
                this.playerMode = 'playout_video';
                this.$nextTick(() => this.mountPlayoutVideo(this.currentPlayout, true));
            } else {
                this.playerMode = 'poster';
            }
        },

        togglePlayerSource() {
            if (this.playerMode === 'watch_embed') {
                this.manualOverride = false;
                if (this.streamOnline) {
                    this.playerMode = 'hls';
                    this.$nextTick(() => this.attachHlsVideo());
                } else if (this.currentPlayout && this.currentPlayout.has_video && this.playoutStatus !== 'PAUSED') {
                    this.playerMode = 'playout_video';
                    this.$nextTick(() => this.mountPlayoutVideo(this.currentPlayout, true));
                } else {
                    this.playerMode = 'poster';
                }
            } else {
                this.manualOverride = true;
                this.destroyPlayoutHls();
                this.playerMode = 'watch_embed';
            }
        },

        switchToNewsVideo() {
            this.manualOverride = true;
            this.destroyPlayoutHls();
            this.playerMode = 'news_video';
        },

        async checkAndAttachHls() {
            if (!this.hlsUrl || this.checking) return;
            this.checking = true;
            try {
                const res = await fetch(this.hlsUrl, { method: 'GET', cache: 'no-store' });
                if (res.ok) {
                    const text = await res.text();
                    if (text && text.includes('#EXTM3U')) {
                        this.streamOnline = true;
                        if (!this.manualOverride && this.playerMode !== 'news_video' && this.playerMode !== 'watch_embed') {
                            this.destroyPlayoutHls();
                            this.playerMode = 'hls';
                            this.$nextTick(() => this.attachHlsVideo());
                        }
                    } else {
                        this.handleOffline();
                    }
                } else {
                    this.handleOffline();
                }
            } catch (err) {
                this.handleOffline();
            } finally {
                this.checking = false;
            }
        },

        handleOffline() {
            this.streamOnline = false;
            this.destroyHls();
            if (this.playerMode === 'hls') {
                if (this.currentPlayout && this.currentPlayout.has_video && this.playoutStatus !== 'PAUSED') {
                    this.playerMode = 'playout_video';
                    this.$nextTick(() => this.mountPlayoutVideo(this.currentPlayout, true));
                } else {
                    this.playerMode = (this.nextPlayout && this.nextPlayout.has_video)
                        ? 'poster'
                        : (this.hasNewsVideo ? 'news_video' : 'poster');
                }
            }
        },

        attachHlsVideo() {
            const video = this.$refs.hlsVideo;
            if (!video || !this.hlsUrl) return;
            this.destroyHls();
            if (window.Hls && window.Hls.isSupported()) {
                const hls = new window.Hls({
                    lowLatencyMode: true,
                    liveSyncDurationCount: 3,
                    maxBufferLength: 10,
                });
                hls.loadSource(this.hlsUrl);
                hls.attachMedia(video);
                hls.on(window.Hls.Events.MANIFEST_PARSED, () => {
                    video.muted = true;
                    video.play().catch(() => {});
                });
                hls.on(window.Hls.Events.ERROR, (event, data) => {
                    if (data && data.fatal) {
                        this.handleOffline();
                    }
                });
                this.hlsInstance = hls;
            } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                video.src = this.hlsUrl;
                video.play().catch(() => {});
            }
        },

        openLiveWatch() {
            if (this.streamOnline) {
                this.manualOverride = false;
                this.playerMode = 'hls';
                this.$nextTick(() => this.attachHlsVideo());
            } else if (this.currentPlayout && this.currentPlayout.has_video && this.playoutStatus !== 'PAUSED') {
                this.switchToPlayout();
            } else {
                this.manualOverride = true;
                this.playerMode = 'watch_embed';
            }
        },
    };
};

// Real-time Sync between Admin Database & Public Homepage/Live Rundown (polls every 10s)
window.nusaLiveSync = function (initial) {
    return {
        onAirTitle: initial.onAirTitle || 'Detik News',
        onAirTime: initial.onAirTime || '24 Jam WIT',
        onAirNotes: initial.onAirNotes || '',
        nextUpTitle: initial.nextUpTitle || 'Program Berikutnya',
        nextUpTime: initial.nextUpTime || 'Segera',
        playoutMode: initial.playoutMode || 'AUTO',
        playoutStatus: initial.playoutStatus || 'PLAY',
        emergencyLive: Boolean(initial.emergencyLive),
        schedule: Array.isArray(initial.schedule) ? initial.schedule : [],
        init() {
            setInterval(() => this.refresh(), 10000);
        },
        async refresh() {
            try {
                const res = await fetch('/api/broadcast/live-status', { cache: 'no-store' });
                if (!res.ok) return;
                const data = await res.json();
                this.emergencyLive = Boolean(data.emergency_live);
                this.playoutMode = data.playout_mode || this.playoutMode;
                this.playoutStatus = data.playout_status || this.playoutStatus;
                if (this.emergencyLive) {
                    this.onAirTitle = 'LIVE STUDIO AMBON';
                } else if (data.on_air) {
                    this.onAirTitle = data.on_air.program_name || this.onAirTitle;
                    this.onAirTime = data.on_air.time_range || this.onAirTime;
                    this.onAirNotes = data.on_air.notes || this.onAirNotes;
                }
                if (data.next_up) {
                    this.nextUpTitle = data.next_up.program_name || this.nextUpTitle;
                    this.nextUpTime = data.next_up.time_range || this.nextUpTime;
                }
                if (Array.isArray(data.schedule)) {
                    this.schedule = data.schedule;
                }
            } catch (e) {}
        },
    };
};
`;

const jsContent = witClockHelper + '\n' + alpineSrc;
const jsHash = createHash('sha256').update(jsContent).digest('hex').slice(0, 8);
const jsFileName = `app-${jsHash}.js`;
writeFileSync(resolve(assetsDir, jsFileName), jsContent, 'utf8');

// 3. Emit Laravel Vite-compatible manifest.json with content-hashed filenames (auto cache-busting)
const manifest = {
    'resources/css/app.css': {
        file: `assets/${cssFileName}`,
        src: 'resources/css/app.css',
        isEntry: true,
    },
    'resources/js/app.js': {
        file: `assets/${jsFileName}`,
        name: 'app',
        src: 'resources/js/app.js',
        isEntry: true,
    },
};

writeFileSync(resolve(buildDir, 'manifest.json'), JSON.stringify(manifest, null, 2), 'utf8');
console.log(`Build complete -> public/build/manifest.json (${cssFileName}, ${jsFileName})`);
