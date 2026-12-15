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

// Live HLS Auto-Connector for Live Detik Ambon (Channel 1 / ch1-live-2026)
window.nusaLivePlayer = function (config) {
    return {
        hlsUrl: config.hlsUrl || '',
        watchUrl: config.watchUrl || '',
        streamKey: config.streamKey || 'ch1-live-2026',
        hasNewsVideo: Boolean(config.hasNewsVideo),
        playerMode: config.hasNewsVideo ? 'news_video' : 'poster',
        streamOnline: false,
        checking: false,
        hlsInstance: null,
        pollTimer: null,
        init() {
            this.checkAndAttachHls();
            this.pollTimer = setInterval(() => {
                if (!this.streamOnline) {
                    this.checkAndAttachHls();
                }
            }, 12000);
        },
        destroyHls() {
            if (this.hlsInstance) {
                try { this.hlsInstance.destroy(); } catch (e) {}
                this.hlsInstance = null;
            }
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
                        if (this.playerMode !== 'news_video' && this.playerMode !== 'watch_embed') {
                            this.playerMode = 'hls';
                        }
                        this.$nextTick(() => this.attachHlsVideo());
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
                this.playerMode = this.hasNewsVideo ? 'news_video' : 'poster';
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
                this.playerMode = 'hls';
                this.$nextTick(() => this.attachHlsVideo());
            } else if (this.watchUrl && this.watchUrl.includes('youtube.com/@')) {
                window.open(this.watchUrl, '_blank', 'noopener,noreferrer');
            } else {
                this.playerMode = 'watch_embed';
            }
        },
    };
};

// Real-time Sync between Admin Database & Public Homepage (polls every 15s)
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
        init() {
            setInterval(() => this.refresh(), 15000);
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
