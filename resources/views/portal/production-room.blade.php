@extends('layouts.tv')

@section('title', 'Ruang Produksi NusaTV Detik Ambon — ' . $stationName)
@section('meta_description', 'Ruang Produksi NusaTV Detik Ambon — Studio kreatif digital untuk produksi berita, video, audio, musik, avatar, kanvas, drama, dan pemasaran NUSA TV Indonesia.')

@section('content')
    <section class="py-6 sm:py-8">
        <div class="mx-auto max-w-7xl px-4">
            <div x-data="nusaProductionRoom()" x-init="init()"
                class="nusa-pr-shell overflow-hidden rounded-3xl border border-blue-300/20 bg-[#0b0d12] text-slate-100 shadow-2xl shadow-blue-950/60">

                {{-- Top Studio Strip --}}
                <div class="nusa-pr-topbar flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-[#10131a] px-4 py-3 sm:px-6">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="sidebarOpen = !sidebarOpen"
                            class="inline-flex items-center justify-center rounded-lg border border-white/15 bg-white/5 p-2 text-slate-200 hover:bg-white/10 lg:hidden"
                            aria-label="Toggle menu ruang produksi">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-[#e11d48] via-[#2563eb] to-[#06b6d4] text-xs font-black text-white shadow">
                            RP
                        </div>
                        <div class="leading-tight">
                            <div class="font-display text-sm font-bold text-white sm:text-base">
                                Ruang Produksi NusaTV Detik Ambon
                            </div>
                            <div class="text-[11px] text-slate-400">
                                Studio Kreatif &amp; Produksi Siaran Digital 24 Jam WIT
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-500/10 px-3 py-1 text-[11px] font-semibold text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            Studio Aktif
                        </span>
                        <span class="rounded-lg border border-white/10 bg-white/5 px-3 py-1 text-[11px] font-semibold text-slate-200"
                            x-text="activeNavLabel"></span>
                        <form method="POST" action="{{ route('production.logout') }}">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center gap-1 rounded-lg border border-rose-400/30 bg-rose-500/10 px-2.5 py-1 text-[11px] font-bold text-rose-200 hover:bg-rose-600 hover:text-white transition"
                                title="Kunci kembali akses Ruang Produksi">
                                <span>🔒</span>
                                <span>Kunci / Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="nusa-pr-layout">
                    {{-- Left Sidebar Menu (Ruang Produksi NusaTV Detik Ambon) --}}
                    <aside :class="sidebarOpen ? 'nusa-pr-sidebar-open' : ''"
                        class="nusa-pr-sidebar border-b border-white/10 bg-[#111319] p-3">

                        {{-- Workspace Selector --}}
                        <div class="mb-3 flex items-center justify-between rounded-xl border border-white/10 bg-white/5 px-2.5 py-2">
                            <div class="flex min-w-0 items-center gap-2">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-indigo-500 text-[10px] font-extrabold text-white">
                                    NT
                                </span>
                                <span class="truncate text-xs font-bold text-white">Ruang Produksi NusaTV</span>
                            </div>
                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/>
                            </svg>
                        </div>

                        {{-- Primary Studio Navigation --}}
                        <div class="space-y-0.5">
                            <template x-for="item in primaryMenus" :key="item.id">
                                <button type="button" @click="selectNav(item)"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-left text-xs font-medium transition"
                                    :class="activeNav === item.id ? 'bg-white/15 font-bold text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white'">
                                    <span class="flex items-center gap-2 truncate">
                                        <span class="text-sm leading-none" x-text="item.icon"></span>
                                        <span class="truncate" x-text="item.label"></span>
                                    </span>
                                    <template x-if="item.badge">
                                        <span class="rounded px-1.5 py-0.5 text-[9px] font-bold uppercase"
                                            :class="item.badge === 'Hot' ? 'bg-amber-500/20 text-amber-300' : 'bg-sky-500/20 text-sky-300'"
                                            x-text="item.badge"></span>
                                    </template>
                                </button>
                            </template>
                        </div>

                        <div class="my-3 border-t border-white/10"></div>

                        {{-- Production AI Tools --}}
                        <div class="space-y-0.5">
                            <template x-for="tool in toolMenus" :key="tool.id">
                                <button type="button" @click="selectNav(tool)"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-left text-xs font-medium transition"
                                    :class="activeNav === tool.id ? 'bg-white/15 font-bold text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white'">
                                    <span class="flex items-center gap-2 truncate">
                                        <span class="text-sm leading-none" x-text="tool.icon"></span>
                                        <span class="truncate" x-text="tool.label"></span>
                                    </span>
                                    <template x-if="tool.badge">
                                        <span class="rounded px-1.5 py-0.5 text-[9px] font-bold uppercase"
                                            :class="tool.badge === 'Hot' ? 'bg-amber-500/20 text-amber-300' : 'bg-sky-500/20 text-sky-300'"
                                            x-text="tool.badge"></span>
                                    </template>
                                </button>
                            </template>
                        </div>

                        <div class="my-3 border-t border-white/10"></div>

                        {{-- Sesi Generatif --}}
                        <div>
                            <div class="flex items-center justify-between gap-1 px-2">
                                <div class="flex items-center gap-1.5 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                                    <span>Sesi Generatif</span>
                                    <span x-show="sessions.length > 0"
                                        class="rounded bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-slate-300"
                                        x-text="sessions.length"></span>
                                </div>
                                <div class="flex items-center gap-1" x-show="sessions.length > 0">
                                    <button type="button" x-show="hasDuplicateSessions()" x-cloak
                                        @click="deduplicateSessions()"
                                        class="rounded px-1.5 py-0.5 text-[9px] font-bold text-sky-300 hover:bg-sky-500/20 hover:text-sky-200 transition"
                                        title="Bersihkan sesi yang ganda/duplikat">
                                        Rapikan
                                    </button>
                                    <button type="button" @click="clearAllSessions()"
                                        class="rounded px-1.5 py-0.5 text-[9px] font-bold text-rose-300/90 hover:bg-rose-500/20 hover:text-rose-200 transition"
                                        title="Hapus semua riwayat Sesi Generatif">
                                        Hapus Semua
                                    </button>
                                </div>
                            </div>
                            <p class="mt-1.5 px-2.5 text-[11px] leading-relaxed text-slate-500" x-show="sessions.length === 0" x-cloak>
                                Belum ada sesi tersimpan
                            </p>
                            <div class="mt-2 space-y-1" x-show="sessions.length > 0">
                                <template x-for="session in sessions" :key="session.id">
                                    <div class="group flex items-center gap-1 rounded-xl px-1.5 py-1 transition"
                                        :class="activeSessionId === session.id ? 'bg-white/15 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white'">
                                        <button type="button" @click="openSession(session)"
                                            class="flex min-w-0 flex-1 items-center gap-2 py-0.5 text-left text-xs">
                                            <img :src="session.thumb" :alt="session.title"
                                                class="h-6 w-6 shrink-0 rounded-md object-cover ring-1 ring-white/15">
                                            <span class="truncate font-medium" x-text="session.title"></span>
                                        </button>
                                        <button type="button" @click.stop="deleteSession(session.id)"
                                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg text-[11px] text-slate-400 opacity-75 transition hover:bg-rose-500/25 hover:text-rose-300 hover:opacity-100"
                                            title="Hapus sesi ini"
                                            aria-label="Hapus sesi">
                                            🗑
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Kanvas Section --}}
                        <div class="mt-4 border-t border-white/10 pt-3">
                            <div class="flex items-center justify-between gap-1 px-2">
                                <div class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                                    Kanvas
                                </div>
                                <button type="button" x-show="canvasItems.length > 0" x-cloak
                                    @click="clearAllCanvas()"
                                    class="rounded px-1.5 py-0.5 text-[9px] font-bold text-rose-300/90 hover:bg-rose-500/20 hover:text-rose-200 transition"
                                    title="Hapus semua item Kanvas">
                                    Hapus Semua
                                </button>
                            </div>
                            <p class="mt-1.5 px-2.5 text-[11px] leading-relaxed text-slate-500" x-show="canvasItems.length === 0">
                                Kanvas Anda akan muncul di sini
                            </p>
                            <div class="mt-1.5 space-y-1" x-show="canvasItems.length > 0">
                                <template x-for="c in canvasItems" :key="c.id">
                                    <div class="flex items-center justify-between gap-1 rounded-lg bg-white/5 px-2 py-1 text-[11px] text-slate-300">
                                        <span class="min-w-0 flex-1 truncate" x-text="c.title"></span>
                                        <button type="button" @click.stop="deleteCanvasItem(c.id)"
                                            class="flex h-5 w-5 shrink-0 items-center justify-center rounded text-slate-400 hover:bg-rose-500/25 hover:text-rose-300 transition"
                                            title="Hapus dari Kanvas"
                                            aria-label="Hapus dari Kanvas">
                                            &times;
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </aside>

                    {{-- Main Studio Workspace Area --}}
                    <div class="nusa-pr-main bg-[radial-gradient(circle_at_top,_rgba(37,99,235,0.16),_transparent_45%),#0b0d12] p-4 sm:p-6">

                        {{-- Center Headline & Mode Pills --}}
                        <div class="nusa-pr-center mx-auto max-w-4xl text-center">
                            <div class="inline-flex items-center gap-2 rounded-full border border-blue-400/25 bg-blue-500/10 px-3 py-1 text-[11px] font-bold tracking-wider text-blue-200 uppercase">
                                Ruang Produksi NusaTV Detik Ambon
                            </div>
                            <h1 class="mt-3 font-display text-2xl font-bold tracking-tight text-white sm:text-3xl">
                                Buat <span class="text-white">apa pun</span> yang Anda bayangkan
                            </h1>

                            {{-- Mode Switcher Pill Bar --}}
                            <div class="nusa-pr-modebar mt-4 inline-flex flex-wrap items-center justify-center gap-1 rounded-full border border-white/10 bg-[#151922] p-1">
                                <template x-for="mode in workspaceModes" :key="mode.id">
                                    <button type="button" @click="selectMode(mode.id)"
                                        class="inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-bold transition"
                                        :class="activeMode === mode.id ? 'bg-white text-[#0b0d12] shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white'">
                                        <span x-text="mode.icon"></span>
                                        <span x-text="mode.label"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- Prompt & AI Composer Box --}}
                        <div class="nusa-pr-composer mx-auto mt-5 max-w-4xl rounded-2xl border border-white/10 bg-[#151820] shadow-xl">
                            {{-- Generator Category Tabs --}}
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 px-3 py-2.5 sm:px-4">
                                <div class="flex flex-wrap items-center gap-1">
                                    <template x-for="tab in composerTabs" :key="tab.id">
                                        <button type="button" @click="selectComposerTab(tab.id)"
                                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                                            :class="activeComposerTab === tab.id ? 'bg-white/15 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-slate-200'"
                                            x-text="tab.label">
                                        </button>
                                    </template>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" x-show="activeComposerTab === 'Video AI'" x-cloak
                                        @click="videoPrecisionOpen = !videoPrecisionOpen"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-blue-400/30 bg-blue-500/10 px-2.5 py-1 text-[11px] font-bold text-blue-200 hover:bg-blue-500/20 transition">
                                        <span>◎</span>
                                        <span x-text="videoPrecisionOpen ? 'Sembunyikan Presisi' : 'Presisi Video AI'"></span>
                                    </button>
                                    <button type="button" x-show="activeComposerTab === 'Audio AI'" x-cloak
                                        @click="audioStudioOpen = !audioStudioOpen"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-amber-400/30 bg-amber-500/10 px-2.5 py-1 text-[11px] font-bold text-amber-200 hover:bg-amber-500/20 transition">
                                        <span>🎙</span>
                                        <span x-text="audioStudioOpen ? 'Sembunyikan Suara' : 'Pilih Suara & Dubbing'"></span>
                                    </button>
                                </div>
                            </div>

                            {{-- Prompt Input Area --}}
                            <div class="p-3 sm:p-4">
                                <div class="flex items-start gap-3">
                                    {{-- Reference Upload Button (+) --}}
                                    <label class="group relative flex h-16 w-14 shrink-0 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl border border-dashed border-white/20 bg-white/5 text-slate-300 transition hover:border-blue-400/60 hover:bg-white/10"
                                        title="Unggah referensi gambar atau naskah">
                                        <input type="file" class="hidden" accept="image/*,video/*,.txt,.pdf" @change="handleReferenceUpload($event)">
                                        <template x-if="currentComposerThumb()">
                                            <img :src="currentComposerThumb()" alt="Referensi" class="h-full w-full object-cover">
                                        </template>
                                        <template x-if="!currentComposerThumb()">
                                            <span class="text-xl font-light text-slate-300 group-hover:text-white">+</span>
                                        </template>
                                        <span x-show="activeComposerTab === 'Video AI' && currentComposerThumb()" x-cloak
                                            class="absolute inset-x-0 bottom-0 bg-black/75 px-1 py-0.5 text-center text-[8px] font-bold text-amber-300 uppercase">
                                            Sumber
                                        </span>
                                    </label>

                                    <div class="flex-1">
                                        <textarea x-model="promptText" rows="3"
                                            @keydown.ctrl.enter.prevent="generateProduction()"
                                            :placeholder="activeComposerTab === 'Video AI' ? 'Animasikan foto sumber secara natural dengan akurasi jurnalistik tinggi.' : 'Mulai dengan ide, naskah, atau unggah referensi. Gunakan @ untuk me-mention elemen atau ketik / untuk skill.'"
                                            class="w-full resize-none bg-transparent text-sm leading-relaxed text-white placeholder-slate-500 focus:outline-none"></textarea>
                                        <div class="mt-1 flex flex-wrap items-center gap-2">
                                            <div x-show="referenceName" x-cloak class="inline-flex items-center gap-2 rounded-md bg-white/10 px-2 py-0.5 text-[11px] text-slate-200">
                                                <span x-text="'Referensi: ' + referenceName"></span>
                                                <button type="button" @click="clearReference()" class="text-rose-400 hover:text-rose-300">&times;</button>
                                            </div>
                                            <div x-show="activeComposerTab === 'Video AI' && !referenceName" x-cloak
                                                class="inline-flex items-center gap-1.5 rounded-md border border-blue-400/25 bg-blue-500/10 px-2 py-0.5 text-[11px] text-blue-200">
                                                <span class="font-bold">Arsip Redaksi:</span>
                                                <span x-text="videoPrecision.source_photo.title + ' (' + videoPrecision.source_photo.id + ')'"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Video AI Precision Control Panel (Only visible on Video AI tab) --}}
                                <div x-show="activeComposerTab === 'Video AI' && videoPrecisionOpen" x-cloak
                                    class="mt-3 rounded-xl border border-white/10 bg-[#0e1117] p-3.5 text-xs">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-2.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded bg-[#e11d48] px-2 py-0.5 text-[10px] font-black tracking-wider text-white uppercase">
                                                Presisi Video AI
                                            </span>
                                            <span class="text-[11px] font-semibold text-slate-300">
                                                Akurasi Jurnalistik • Ruang Produksi NusaTV Detik Ambon
                                            </span>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <button type="button" @click="resetVideoPrecisionPreset()"
                                                class="rounded-md border border-white/10 bg-white/5 px-2 py-1 text-[10px] font-bold text-slate-300 hover:bg-white/10 hover:text-white transition">
                                                Reset Preset Redaksi
                                            </button>
                                            <button type="button" @click="showVideoJson = !showVideoJson"
                                                class="rounded-md border border-blue-400/30 bg-blue-500/15 px-2 py-1 text-[10px] font-bold text-blue-200 hover:bg-blue-500/25 transition"
                                                x-text="showVideoJson ? 'Tutup JSON' : '{ } Lihat JSON'"></button>
                                        </div>
                                    </div>

                                    {{-- Row 1: Source Photo Archive & Output Settings --}}
                                    <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-12">
                                        <div class="md:col-span-6">
                                            <label class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                                                Foto Sumber (Arsip Redaksi / Unggahan)
                                            </label>
                                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                                <template x-for="photo in newsroomPhotos" :key="photo.id">
                                                    <button type="button" @click="selectNewsroomPhoto(photo)"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border px-2 py-1 text-[11px] font-semibold transition"
                                                        :class="videoPrecision.source_photo.id === photo.id && videoPrecision.source_photo.type === 'newsroom_archive' ? 'border-blue-400 bg-blue-500/20 text-white' : 'border-white/10 bg-white/5 text-slate-300 hover:bg-white/10'">
                                                        <img :src="photo.image" :alt="photo.title" class="h-4 w-5 rounded object-cover">
                                                        <span x-text="photo.title"></span>
                                                    </button>
                                                </template>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-3 gap-2 md:col-span-6">
                                            <div>
                                                <label class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">Rasio</label>
                                                <select x-model="videoPrecision.output.aspect_ratio"
                                                    class="mt-1.5 w-full rounded-lg border border-white/10 bg-[#151820] px-2 py-1.5 text-[11px] font-semibold text-white focus:border-blue-400 focus:outline-none">
                                                    <option value="16:9">16:9</option>
                                                    <option value="9:16">9:16</option>
                                                    <option value="1:1">1:1</option>
                                                    <option value="4:5">4:5</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">Durasi</label>
                                                <select x-model="videoPrecision.output.duration"
                                                    class="mt-1.5 w-full rounded-lg border border-white/10 bg-[#151820] px-2 py-1.5 text-[11px] font-semibold text-white focus:border-blue-400 focus:outline-none">
                                                    <option value="4d">4d</option>
                                                    <option value="5d">5d</option>
                                                    <option value="6d">6d</option>
                                                    <option value="8d">8d</option>
                                                    <option value="10d">10d</option>
                                                    <option value="12d">12d</option>
                                                    <option value="15d">15d</option>
                                                    <option value="30d">30d</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">Overlay</label>
                                                <button type="button" @click="videoPrecision.output.lower_third_overlay = !videoPrecision.output.lower_third_overlay"
                                                    class="mt-1.5 flex w-full items-center justify-center rounded-lg border px-2 py-1.5 text-[11px] font-bold transition"
                                                    :class="videoPrecision.output.lower_third_overlay ? 'border-emerald-400/40 bg-emerald-500/15 text-emerald-300' : 'border-white/10 bg-white/5 text-slate-400'">
                                                    <span x-text="videoPrecision.output.lower_third_overlay ? 'Lower-Third ON' : 'Lower-Third OFF'"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Row 2: Precision Camera, Focal Region & Subject Lock --}}
                                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                        <div>
                                            <label class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">Area Fokus</label>
                                            <select x-model="videoPrecision.precision.focal_region"
                                                class="mt-1 w-full rounded-lg border border-white/10 bg-[#151820] px-2.5 py-1.5 text-[11px] font-semibold text-white focus:border-blue-400 focus:outline-none">
                                                <option value="Subjek Utama">Subjek Utama</option>
                                                <option value="Wajah Narasumber">Wajah Narasumber</option>
                                                <option value="Latar & Lingkungan">Latar &amp; Lingkungan</option>
                                                <option value="Teks & Grafis">Teks &amp; Grafis</option>
                                                <option value="Seluruh Bingkai">Seluruh Bingkai</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">Gerakan Kamera</label>
                                            <select x-model="videoPrecision.precision.camera_movement"
                                                class="mt-1 w-full rounded-lg border border-white/10 bg-[#151820] px-2.5 py-1.5 text-[11px] font-semibold text-white focus:border-blue-400 focus:outline-none">
                                                <option value="Handheld Liputan">Handheld Liputan</option>
                                                <option value="Statis Tripod">Statis Tripod</option>
                                                <option value="Slow Pan Kiri-Kanan">Slow Pan Kiri-Kanan</option>
                                                <option value="Dolly Zoom Halus">Dolly Zoom Halus</option>
                                                <option value="Aerial Tracking">Aerial Tracking</option>
                                                <option value="Orbit Subjek">Orbit Subjek</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">Kunci Subjek</label>
                                            <button type="button" @click="videoPrecision.precision.subject_lock = !videoPrecision.precision.subject_lock"
                                                class="mt-1 flex w-full items-center justify-between rounded-lg border px-2.5 py-1.5 text-[11px] font-bold transition"
                                                :class="videoPrecision.precision.subject_lock ? 'border-amber-400/40 bg-amber-500/15 text-amber-300' : 'border-white/10 bg-white/5 text-slate-400'">
                                                <span>Subject Lock</span>
                                                <span x-text="videoPrecision.precision.subject_lock ? 'AKTIF' : 'NONAKTIF'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Row 3: Precision Sliders --}}
                                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                        <div class="rounded-lg border border-white/5 bg-white/[0.03] px-2.5 py-2">
                                            <div class="flex items-center justify-between text-[11px]">
                                                <span class="font-semibold text-slate-300">Intensitas Gerak</span>
                                                <span class="font-mono font-bold text-amber-300" x-text="videoPrecision.precision.motion_intensity + '/10'"></span>
                                            </div>
                                            <input type="range" min="1" max="10" step="1"
                                                x-model.number="videoPrecision.precision.motion_intensity"
                                                class="mt-1.5 h-1.5 w-full cursor-pointer accent-rose-500">
                                        </div>

                                        <div class="rounded-lg border border-white/5 bg-white/[0.03] px-2.5 py-2">
                                            <div class="flex items-center justify-between text-[11px]">
                                                <span class="font-semibold text-slate-300">Kunci Konsistensi</span>
                                                <span class="font-mono font-bold text-sky-300" x-text="videoPrecision.precision.consistency_lock_pct + '%'"></span>
                                            </div>
                                            <input type="range" min="50" max="100" step="5"
                                                x-model.number="videoPrecision.precision.consistency_lock_pct"
                                                class="mt-1.5 h-1.5 w-full cursor-pointer accent-sky-500">
                                        </div>

                                        <div class="rounded-lg border border-white/5 bg-white/[0.03] px-2.5 py-2">
                                            <div class="flex items-center justify-between text-[11px]">
                                                <span class="font-semibold text-slate-300">Kontinuitas Frame</span>
                                                <span class="font-mono font-bold text-emerald-300" x-text="videoPrecision.precision.frame_continuity_pct + '%'"></span>
                                            </div>
                                            <input type="range" min="50" max="100" step="5"
                                                x-model.number="videoPrecision.precision.frame_continuity_pct"
                                                class="mt-1.5 h-1.5 w-full cursor-pointer accent-emerald-500">
                                        </div>
                                    </div>

                                    {{-- Row 4: Animation Mode & Newsroom Notes --}}
                                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-12">
                                        <div class="sm:col-span-5">
                                            <label class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">Mode Foto ke Video</label>
                                            <select x-model="videoPrecision.animation_mode"
                                                class="mt-1 w-full rounded-lg border border-white/10 bg-[#151820] px-2.5 py-1.5 text-xs font-semibold text-white focus:border-blue-400 focus:outline-none">
                                                <option value="auto">Auto (Sesuai Prompt)</option>
                                                <option value="presenter">Presenter Berbicara (Lip-Sync)</option>
                                                <option value="field">Adegan Lapangan (Air/Cuaca)</option>
                                                <option value="cinematic">Sinematik &amp; Studio</option>
                                            </select>
                                        </div>
                                        <div class="sm:col-span-7">
                                            <label class="block text-[10px] font-bold tracking-wider text-slate-400 uppercase">Catatan Redaksi (Newsroom Notes)</label>
                                            <input type="text" x-model="videoPrecision.newsroom_notes"
                                                placeholder="Pantauan Lapangan Redaksi — Akurasi visual & konteks berita"
                                                class="mt-1 w-full rounded-lg border border-white/10 bg-[#151820] px-3 py-1.5 text-xs text-white placeholder-slate-500 focus:border-blue-400 focus:outline-none">
                                        </div>
                                    </div>

                                    {{-- Collapsible Precision JSON Preview --}}
                                    <div x-show="showVideoJson" x-cloak class="mt-3 rounded-lg border border-blue-400/25 bg-[#090c12] p-3">
                                        <div class="mb-1.5 flex items-center justify-between">
                                            <span class="font-mono text-[10px] font-bold text-blue-300 uppercase">Spesifikasi Payload Video AI (JSON)</span>
                                            <button type="button" @click="copyPrecisionJson()"
                                                class="rounded bg-white/10 px-2 py-0.5 text-[10px] font-bold text-white hover:bg-white/20 transition"
                                                x-text="jsonCopied ? '✓ Tersalin' : 'Salin JSON'"></button>
                                        </div>
                                        <pre class="max-h-56 overflow-auto font-mono text-[11px] leading-relaxed text-emerald-300 scrollbar-thin"
                                            x-text="JSON.stringify(buildVideoPrecisionPayload(), null, 2)"></pre>
                                    </div>
                                </div>

                                {{-- Audio AI Studio Panel: Male/Female Voices, News Anchor & Dubbing --}}
                                <div x-show="activeComposerTab === 'Audio AI' && audioStudioOpen" x-cloak
                                    class="mt-3 rounded-xl border border-white/10 bg-[#0e1117] p-3.5 text-xs">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-2.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded bg-[#e11d48] px-2 py-0.5 text-[10px] font-black tracking-wider text-white uppercase">
                                                Studio Suara &amp; Dubbing
                                            </span>
                                            <span class="text-[11px] font-semibold text-slate-300">
                                                Pilihan Pembaca Berita &amp; Pengisi Suara (Laki-laki &amp; Perempuan)
                                            </span>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1">
                                            <template x-for="flt in voiceFilters" :key="flt.id">
                                                <button type="button" @click="voiceFilter = flt.id"
                                                    class="rounded-md px-2 py-1 text-[10px] font-bold transition"
                                                    :class="voiceFilter === flt.id ? 'bg-blue-500 text-white' : 'bg-white/5 text-slate-300 hover:bg-white/10'"
                                                    x-text="flt.label"></button>
                                            </template>
                                            <button type="button" @click="cloneDrawerOpen = !cloneDrawerOpen"
                                                class="ml-1 rounded-md border px-2.5 py-1 text-[10px] font-extrabold transition"
                                                :class="cloneDrawerOpen ? 'border-purple-400 bg-purple-500/30 text-purple-100' : 'border-purple-400/40 bg-purple-500/15 text-purple-200 hover:bg-purple-500/25'">
                                                <span x-text="cloneDrawerOpen ? '✕ Tutup Cloning' : '🧬 + Cloning Suara'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Voice Cloning Drawer (Upload sample OR Record mic to clone another person's voice) --}}
                                    <div x-show="cloneDrawerOpen" x-cloak
                                        class="mt-3 rounded-xl border border-purple-400/35 bg-[#12101f] p-3">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-2">
                                            <div>
                                                <div class="text-xs font-extrabold text-purple-200">🧬 Cloning Suara dari Orang Lain</div>
                                                <p class="text-[10.5px] text-slate-400">
                                                    Unggah rekaman suara orang (MP3/WAV/M4A/OGG, 5–30 detik) atau rekam langsung lewat mikrofon untuk meniru karakter suaranya.
                                                </p>
                                            </div>
                                        </div>

                                        <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-12">
                                            <div class="sm:col-span-5">
                                                <label class="block text-[10px] font-bold text-slate-300 uppercase">Nama Profil Suara</label>
                                                <input type="text" x-model="cloneForm.name"
                                                    placeholder="Contoh: Suara Presenter Ambon"
                                                    class="mt-1 w-full rounded-lg border border-white/15 bg-[#151820] px-2.5 py-1.5 text-xs text-white placeholder-slate-500 focus:border-purple-400 focus:outline-none">
                                            </div>
                                            <div class="sm:col-span-3">
                                                <label class="block text-[10px] font-bold text-slate-300 uppercase">Jenis Suara</label>
                                                <select x-model="cloneForm.gender"
                                                    class="mt-1 w-full rounded-lg border border-white/15 bg-[#151820] px-2 py-1.5 text-xs text-white focus:border-purple-400 focus:outline-none">
                                                    <option value="female">♀ Perempuan</option>
                                                    <option value="male">♂ Laki-laki</option>
                                                </select>
                                            </div>
                                            <div class="sm:col-span-4">
                                                <label class="block text-[10px] font-bold text-slate-300 uppercase">Peran</label>
                                                <select x-model="cloneForm.role"
                                                    class="mt-1 w-full rounded-lg border border-white/15 bg-[#151820] px-2 py-1.5 text-xs text-white focus:border-purple-400 focus:outline-none">
                                                    <option value="news_anchor">Pembaca Berita</option>
                                                    <option value="dubbing">Dubbing / Pengisi Suara</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mt-3 flex flex-wrap items-center gap-2">
                                            <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-[11px] font-bold text-white hover:bg-white/10 transition">
                                                <input type="file" class="hidden" accept="audio/*,.mp3,.wav,.m4a,.ogg,.webm" @change="handleCloneFileUpload($event)">
                                                <span>📁 Unggah Sampel Audio</span>
                                            </label>

                                            <button type="button" @click="toggleMicRecording()"
                                                class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-[11px] font-bold transition"
                                                :class="isRecordingClone ? 'border-rose-400 bg-rose-600 text-white animate-pulse' : 'border-white/15 bg-white/5 text-slate-200 hover:bg-white/10'">
                                                <span x-text="isRecordingClone ? ('⏹ Stop Rekam (' + recordSeconds + 'd)') : '🎙 Rekam Suara (Mic)'"></span>
                                            </button>

                                            <button type="button" @click="saveClonedVoiceProfile()"
                                                :disabled="cloneSaving || !cloneForm.audioData"
                                                class="ml-auto inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-[#e11d48] to-purple-600 px-3.5 py-1.5 text-[11px] font-extrabold text-white shadow hover:brightness-110 disabled:opacity-45 transition">
                                                <span x-text="cloneSaving ? '⏳ Menyimpan...' : '🧬 Simpan Cloning Suara'"></span>
                                            </button>
                                        </div>

                                        <div x-show="cloneStatusText" x-cloak
                                            class="mt-2 rounded-lg border border-purple-400/25 bg-black/35 px-2.5 py-1.5 font-mono text-[10.5px] text-purple-200"
                                            x-text="cloneStatusText"></div>
                                    </div>

                                    {{-- Voice Talent Cards Grid --}}
                                    <div class="nusa-pr-voice-grid mt-3">
                                        <template x-for="v in filteredVoices()" :key="v.id">
                                            <div @click="selectVoice(v.id)"
                                                class="flex cursor-pointer items-center justify-between gap-2 rounded-xl border p-2.5 transition"
                                                :class="selectedVoiceId === v.id ? 'border-amber-400/70 bg-amber-500/10' : 'border-white/10 bg-[#151820] hover:border-blue-400/40'">
                                                <div class="flex min-w-0 items-center gap-2.5">
                                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs font-extrabold text-white"
                                                        :class="v.is_cloned ? 'bg-purple-600' : (v.gender === 'male' ? 'bg-blue-600/80' : 'bg-rose-600/80')">
                                                        <span x-text="v.is_cloned ? '🧬' : (v.gender === 'male' ? '♂' : '♀')"></span>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="flex flex-wrap items-center gap-1.5">
                                                            <span class="truncate text-xs font-bold text-white" x-text="v.name"></span>
                                                            <template x-if="v.is_cloned">
                                                                <span class="rounded bg-purple-500/25 px-1.5 py-0.5 text-[9px] font-black text-purple-200 uppercase">CLONED</span>
                                                            </template>
                                                            <span class="rounded px-1.5 py-0.5 text-[9px] font-bold uppercase"
                                                                :class="v.gender === 'male' ? 'bg-sky-500/20 text-sky-300' : 'bg-rose-500/20 text-rose-300'"
                                                                x-text="v.gender_label"></span>
                                                            <span class="rounded px-1.5 py-0.5 text-[9px] font-bold uppercase"
                                                                :class="v.role === 'news_anchor' ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-300'"
                                                                x-text="v.role_label"></span>
                                                        </div>
                                                        <p class="mt-0.5 truncate text-[10.5px] text-slate-400" x-text="v.style"></p>
                                                    </div>
                                                </div>
                                                <div class="flex shrink-0 items-center gap-1">
                                                    <button type="button" @click.stop="auditionVoice(v)"
                                                        class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-[10px] font-bold text-white hover:bg-[#e11d48] hover:border-[#e11d48] transition"
                                                        :disabled="auditioningVoiceId === v.id"
                                                        x-text="auditioningVoiceId === v.id ? '⏳' : '▶ Tes'"></button>
                                                    <template x-if="v.is_cloned">
                                                        <button type="button" @click.stop="deleteClonedVoice(v.id)"
                                                            class="rounded-lg border border-rose-400/25 bg-rose-500/10 px-1.5 py-1 text-[10px] text-rose-300 hover:bg-rose-600 hover:text-white transition"
                                                            title="Hapus suara kloning">🗑</button>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    {{-- Speed & Pitch Fine Tuning --}}
                                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <div class="rounded-lg border border-white/5 bg-white/[0.03] px-2.5 py-2">
                                            <div class="flex items-center justify-between text-[11px]">
                                                <span class="font-semibold text-slate-300">Kecepatan Bicara</span>
                                                <span class="font-mono font-bold text-amber-300" x-text="(voiceRateOffset >= 0 ? '+' : '') + voiceRateOffset + '%'"></span>
                                            </div>
                                            <input type="range" min="-20" max="20" step="2"
                                                x-model.number="voiceRateOffset"
                                                class="mt-1.5 h-1.5 w-full cursor-pointer accent-amber-400">
                                        </div>
                                        <div class="rounded-lg border border-white/5 bg-white/[0.03] px-2.5 py-2">
                                            <div class="flex items-center justify-between text-[11px]">
                                                <span class="font-semibold text-slate-300">Karakter Nada (Pitch)</span>
                                                <span class="font-mono font-bold text-sky-300" x-text="(voicePitchOffset >= 0 ? '+' : '') + voicePitchOffset + 'Hz'"></span>
                                            </div>
                                            <input type="range" min="-12" max="12" step="2"
                                                x-model.number="voicePitchOffset"
                                                class="mt-1.5 h-1.5 w-full cursor-pointer accent-sky-400">
                                        </div>
                                    </div>
                                </div>

                                {{-- Bottom Composer Controls --}}
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-white/5 pt-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <button type="button" @click="autoMode = !autoMode"
                                            class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold transition"
                                            :class="autoMode ? 'bg-white/15 text-white' : 'bg-white/5 text-slate-400 hover:text-white'">
                                            <span>⚙</span>
                                            <span>Auto</span>
                                        </button>
                                        <button type="button" @click="showAllSkills = !showAllSkills"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-white/5 px-2.5 py-1 text-xs font-semibold text-slate-300 hover:bg-white/10 hover:text-white transition">
                                            <span>✦</span>
                                            <span>Skill</span>
                                        </button>
                                        <button type="button" @click="insertAtMention()"
                                            class="inline-flex items-center justify-center rounded-lg bg-white/5 px-2.5 py-1 text-xs font-bold text-slate-300 hover:bg-white/10 hover:text-white transition"
                                            title="Sisipkan mention elemen">
                                            @
                                        </button>
                                        <select x-model="selectedVoiceId"
                                            class="rounded-lg border border-white/10 bg-[#0e1117] px-2 py-1 text-[11px] font-semibold text-amber-200 focus:border-amber-400 focus:outline-none"
                                            title="Pilih Pengisi Suara / Pembaca Berita">
                                            <optgroup label="Pembaca Berita (News Anchor)">
                                                <template x-for="v in voiceCatalog.filter(i => !i.is_cloned && i.role === 'news_anchor')" :key="v.id">
                                                    <option :value="v.id" x-text="(v.gender === 'male' ? '♂ ' : '♀ ') + v.name + ' (' + v.gender_label + ' • Berita)'"></option>
                                                </template>
                                            </optgroup>
                                            <optgroup label="Dubbing / Pengisi Suara">
                                                <template x-for="v in voiceCatalog.filter(i => !i.is_cloned && i.role === 'dubbing')" :key="v.id">
                                                    <option :value="v.id" x-text="(v.gender === 'male' ? '♂ ' : '♀ ') + v.name + ' (' + v.gender_label + ' • Dubbing)'"></option>
                                                </template>
                                            </optgroup>
                                            <template x-if="voiceCatalog.some(i => i.is_cloned)">
                                                <optgroup label="🧬 Cloning Suara (Orang Lain)">
                                                    <template x-for="v in voiceCatalog.filter(i => i.is_cloned)" :key="v.id">
                                                        <option :value="v.id" x-text="'🧬 ' + v.name + ' (' + v.gender_label + ')'"></option>
                                                    </template>
                                                </optgroup>
                                            </template>
                                        </select>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <select x-model="selectedEngine"
                                            class="rounded-lg border border-white/10 bg-[#0e1117] px-2.5 py-1.5 text-xs font-semibold text-slate-200 focus:border-blue-400 focus:outline-none">
                                            <option value="Auto (Redaksi Smart)">Auto (Redaksi Smart)</option>
                                            <option value="Ruang Produksi NusaTV Engine 2.0">Ruang Produksi NusaTV Engine 2.0</option>
                                            <option value="NusaTV Broadcast Pro 4K">NusaTV Broadcast Pro 4K</option>
                                            <option value="NusaTV Newsroom Fast">NusaTV Newsroom Fast</option>
                                        </select>
                                        <button type="button" @click="generateProduction()"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-r from-[#e11d48] to-[#2563eb] text-sm font-black text-white shadow-lg transition hover:brightness-110"
                                            title="Hasilkan di Ruang Produksi NusaTV Detik Ambon">
                                            ↑
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Quick Skill Chips --}}
                        <div class="mx-auto mt-3 flex max-w-4xl flex-wrap items-center justify-center gap-2">
                            <template x-for="skill in displayedSkills()" :key="skill.cmd">
                                <button type="button" @click="appendSkill(skill.cmd)"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-[#151820] px-3 py-1.5 text-[11px] font-medium text-slate-200 hover:border-blue-400/50 hover:bg-white/10 transition">
                                    <span x-text="skill.cmd"></span>
                                    <template x-if="skill.badge">
                                        <span class="rounded px-1.5 py-0.5 text-[9px] font-bold uppercase"
                                            :class="skill.badge === 'Hot' ? 'bg-amber-500/20 text-amber-300' : 'bg-sky-500/20 text-sky-300'"
                                            x-text="skill.badge"></span>
                                    </template>
                                </button>
                            </template>
                            <button type="button" @click="showAllSkills = !showAllSkills"
                                class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-[#151820] px-3 py-1.5 text-[11px] font-semibold text-slate-300 hover:bg-white/10 hover:text-white transition">
                                <span x-text="showAllSkills ? 'Ringkas' : 'Skill lainnya ›'"></span>
                            </button>
                        </div>

                        {{-- Active Session / Generation Result Preview --}}
                        <div x-show="activeResult" x-cloak class="mx-auto mt-5 max-w-4xl rounded-2xl border border-blue-400/30 bg-[#121826] p-4 sm:p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded bg-[#e11d48] px-2 py-0.5 text-[10px] font-black tracking-wider text-white uppercase">
                                            Ruang Produksi NusaTV Detik Ambon
                                        </span>
                                        <span class="rounded bg-white/10 px-2 py-0.5 text-[10px] font-semibold text-blue-200" x-text="activeResult?.tab"></span>
                                        <span class="rounded bg-white/10 px-2 py-0.5 text-[10px] font-semibold text-amber-300" x-text="activeResult?.engine"></span>
                                    </div>
                                    <h3 class="mt-2 font-display text-base font-bold text-white" x-text="activeResult?.title"></h3>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-300" x-text="activeResult?.prompt"></p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <button type="button" x-show="falConfigured" x-cloak
                                        @click="renderCloudAiVideo()" :disabled="cloudAiRendering"
                                        class="rounded-lg bg-gradient-to-r from-[#e11d48] to-[#2563eb] px-3 py-1.5 text-[11px] font-extrabold text-white shadow hover:brightness-110 disabled:opacity-60 transition"
                                        x-text="cloudAiRendering ? '⏳ Merender Video AI...' : '⚡ Render Video AI (MP4)'"></button>
                                    <button type="button" x-show="activeResult?.precisionPayload" x-cloak
                                        @click="copyPrecisionJson(activeResult?.precisionPayload)"
                                        class="rounded-lg border border-emerald-400/30 bg-emerald-500/15 px-3 py-1.5 text-[11px] font-bold text-emerald-200 hover:bg-emerald-500/25 transition"
                                        x-text="jsonCopied ? '✓ JSON Tersalin' : '{ } Salin JSON'"></button>
                                    <button type="button" @click="saveToCanvas()"
                                        class="rounded-lg border border-blue-400/30 bg-blue-500/15 px-3 py-1.5 text-[11px] font-bold text-blue-200 hover:bg-blue-500/25 transition">
                                        + Simpan ke Kanvas
                                    </button>
                                    <button type="button" @click="deleteSession(activeResult?.id)"
                                        class="rounded-lg border border-rose-400/30 bg-rose-500/10 px-2.5 py-1.5 text-[11px] font-bold text-rose-200 hover:bg-rose-600 hover:text-white transition"
                                        title="Hapus sesi ini dari daftar Sesi Generatif">
                                        🗑 Hapus
                                    </button>
                                    <button type="button" @click="closeResult()"
                                        class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1.5 text-xs text-slate-400 hover:text-white">
                                        Tutup
                                    </button>
                                </div>
                            </div>

                            {{-- Playable Generated Video Player (Works for ALL tabs: Agen AI, Video AI, etc.) --}}
                            <div class="mt-4" :class="activeResult?.precisionPayload ? 'nusa-pr-result-split' : ''">
                                <div class="min-w-0">
                                    {{-- Video Stage --}}
                                    <div x-ref="playerFrame"
                                        class="relative mx-auto overflow-hidden rounded-xl border border-white/15 bg-black shadow-2xl"
                                        :class="previewAspectClass(activeResult?.precisionPayload?.output?.aspect_ratio || '16:9')">

                                        {{-- Real-Time Playable Canvas Video --}}
                                        <canvas x-ref="resultCanvas"
                                            x-show="!showNativeVideo || !recordedVideoUrl"
                                            @click="handleCanvasClick($event)"
                                            :class="calibratingFace ? 'cursor-crosshair' : 'cursor-pointer'"
                                            class="h-full w-full object-contain bg-black"></canvas>

                                        {{-- Calibration Hint Banner (only while user clicks Kalibrasi Mulut) --}}
                                        <div x-show="calibratingFace" x-cloak
                                            class="pointer-events-none absolute inset-x-3 top-12 rounded-lg border border-amber-400/60 bg-black/80 px-3 py-1.5 text-center text-[11px] font-bold text-amber-300 shadow-lg">
                                            Klik tepat pada posisi mulut presenter di video untuk mengunci sinkronisasi bibir (Lip-Sync)
                                        </div>

                                        {{-- Native HTML5 <video controls> once rendered/exported --}}
                                        <video x-ref="recordedVideoEl"
                                            x-show="showNativeVideo && recordedVideoUrl" x-cloak
                                            :src="recordedVideoUrl"
                                            controls playsinline
                                            class="h-full w-full bg-black object-contain"></video>

                                        {{-- Center Play Overlay Button when Paused --}}
                                        <button type="button"
                                            x-show="!previewPlaying && (!showNativeVideo || !recordedVideoUrl)" x-cloak
                                            @click="togglePlayback()"
                                            class="absolute inset-0 flex items-center justify-center bg-black/35 transition hover:bg-black/20"
                                            aria-label="Putar Video Hasil Generate">
                                            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[#e11d48]/95 pl-1 text-xl text-white shadow-xl shadow-rose-600/50 ring-2 ring-white/40 transition hover:scale-105">
                                                ▶
                                            </span>
                                        </button>

                                        {{-- Recording Progress Overlay --}}
                                        <div x-show="isExportingVideo" x-cloak
                                            class="absolute inset-0 flex flex-col items-center justify-center bg-black/65 backdrop-blur-sm">
                                            <div class="rounded-xl border border-rose-400/40 bg-[#0b2156]/90 px-4 py-3 text-center shadow-xl">
                                                <div class="flex items-center justify-center gap-2 text-xs font-extrabold text-white">
                                                    <span class="h-2.5 w-2.5 rounded-full bg-rose-500 animate-ping"></span>
                                                    <span x-text="'Merender Video... ' + exportProgress + '%'"></span>
                                                </div>
                                                <div class="mt-2 h-1.5 w-44 overflow-hidden rounded-full bg-white/15">
                                                    <div class="h-full rounded-full bg-gradient-to-r from-[#e11d48] to-amber-400 transition-all duration-150"
                                                        :style="'width: ' + exportProgress + '%'"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Video Player Controls Bar --}}
                                    <div class="mt-2.5 rounded-xl border border-white/10 bg-[#0c1018] p-2.5">
                                        <div class="flex items-center gap-2.5">
                                            <button type="button" @click="togglePlayback()"
                                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#e11d48] text-xs font-black text-white shadow hover:bg-rose-500 transition"
                                                :title="previewPlaying ? 'Jeda Video' : 'Putar Video'">
                                                <span x-text="previewPlaying ? '⏸' : '▶'"></span>
                                            </button>
                                            <button type="button" @click="restartPlayback()"
                                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-xs font-bold text-slate-200 hover:bg-white/10 hover:text-white transition"
                                                title="Putar Ulang dari Awal">
                                                ↻
                                            </button>

                                            <div class="flex flex-1 items-center gap-2">
                                                <span class="font-mono text-[10px] font-bold text-slate-300" x-text="formatTimecode(playbackTime)"></span>
                                                <input type="range" min="0" :max="playerDuration" step="0.05"
                                                    :value="playbackTime"
                                                    @input="seekPlayback($event.target.value)"
                                                    class="h-1.5 flex-1 cursor-pointer accent-[#e11d48]">
                                                <span class="font-mono text-[10px] font-bold text-slate-400" x-text="formatTimecode(playerDuration)"></span>
                                            </div>

                                            <button type="button" @click="toggleNarration()"
                                                class="inline-flex items-center gap-1 rounded-lg border px-2 py-1.5 text-[10px] font-bold transition"
                                                :class="narrationEnabled ? 'border-amber-400/40 bg-amber-500/15 text-amber-300' : 'border-white/10 bg-white/5 text-slate-300 hover:bg-white/10'"
                                                title="Aktifkan/Matikan Narasi Suara Bahasa Indonesia">
                                                <span x-text="narrationEnabled ? ('🔊 ' + audioStatus) : '🔇 Bisu'"></span>
                                            </button>

                                            <button type="button" @click="downloadNarrationMp3()"
                                                class="inline-flex items-center gap-1 rounded-lg border border-amber-400/30 bg-amber-500/10 px-2 py-1.5 text-[10px] font-bold text-amber-200 hover:bg-amber-500/20 transition"
                                                title="Unduh Audio Narasi Bahasa Indonesia (.mp3) untuk Lip-Sync Kling AI">
                                                <span>⬇ MP3</span>
                                            </button>

                                            <button type="button" @click="renderCloudAiVideo()" :disabled="cloudAiRendering"
                                                class="inline-flex items-center gap-1 rounded-lg border px-2.5 py-1.5 text-[10px] font-bold disabled:opacity-60 transition"
                                                :class="falConfigured ? 'border-emerald-400/45 bg-emerald-500/20 text-emerald-200 hover:bg-emerald-500/30' : 'border-purple-400/35 bg-purple-500/15 text-purple-200 hover:bg-purple-500/25'"
                                                :title="'Render Video AI HD Fotorealistik via ' + aiProviderLabel">
                                                <span x-text="cloudAiRendering ? '⏳ Render AI...' : '⚡ Render AI HD'"></span>
                                            </button>

                                            <button type="button" @click="exportVideoWebm()" :disabled="isExportingVideo"
                                                class="inline-flex items-center gap-1 rounded-lg border border-sky-400/35 bg-sky-500/15 px-2.5 py-1.5 text-[10px] font-bold text-sky-200 hover:bg-sky-500/25 disabled:opacity-50 transition"
                                                title="Rekam & Unduh Video WebM">
                                                <span x-text="isExportingVideo ? (exportProgress + '%') : '⬇ Unduh Video'"></span>
                                            </button>

                                            <button type="button" @click="toggleFullscreen()"
                                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-xs text-slate-300 hover:bg-white/10 hover:text-white transition"
                                                title="Layar Penuh">
                                                ⛶
                                            </button>
                                        </div>

                                        {{-- Mode switcher between Live Preview & Exported Native Video + Telemetry --}}
                                        <div class="mt-2 flex flex-wrap items-center justify-between gap-2 border-t border-white/5 pt-2 text-[10px]">
                                            <div class="flex flex-wrap items-center gap-1.5 font-mono text-slate-300">
                                                <span class="rounded bg-emerald-500/15 px-2 py-0.5 font-bold text-emerald-300">● SIAP DIPUTAR</span>
                                                <span class="rounded bg-blue-500/15 px-2 py-0.5 font-bold text-blue-200"
                                                    x-text="activeAnimationLabel()"></span>
                                                <span class="rounded bg-white/5 px-2 py-0.5"
                                                    x-text="'Kamera: ' + (activeResult?.precisionPayload?.precision?.camera_movement || 'Handheld Liputan')"></span>
                                                <span class="rounded bg-white/5 px-2 py-0.5"
                                                    x-text="'Rasio: ' + (activeResult?.precisionPayload?.output?.aspect_ratio || '16:9') + ' • ' + (activeResult?.precisionPayload?.output?.duration || '10d')"></span>
                                                <template x-if="activeResult?.precisionPayload">
                                                    <span class="rounded bg-white/5 px-2 py-0.5"
                                                        x-text="'Konsistensi: ' + activeResult.precisionPayload.precision.consistency_lock_pct + '% • Frame: ' + activeResult.precisionPayload.precision.frame_continuity_pct + '%'"></span>
                                                </template>
                                            </div>

                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <select x-show="!activeResult?.sourceVideoUrl" x-cloak
                                                    :value="selectedVoiceId"
                                                    @change="switchLiveVoice($event.target.value)"
                                                    class="rounded-md border border-amber-400/30 bg-[#151820] px-2 py-0.5 text-[10px] font-bold text-amber-200 focus:border-amber-400 focus:outline-none"
                                                    title="Ganti Suara Pembaca Berita / Dubbing secara langsung">
                                                    <template x-for="v in voiceCatalog" :key="v.id">
                                                        <option :value="v.id" x-text="(v.gender === 'male' ? '♂ ' : '♀ ') + v.name + ' (' + v.role_label + ')'"></option>
                                                    </template>
                                                </select>
                                                <button type="button"
                                                    x-show="resolvedAnimationMode() === 'presenter' && (!showNativeVideo || !recordedVideoUrl)" x-cloak
                                                    @click="calibratingFace = !calibratingFace"
                                                    class="rounded-md border px-2 py-0.5 font-bold transition"
                                                    :class="calibratingFace ? 'border-amber-400 bg-amber-500/25 text-amber-200' : 'border-white/15 bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white'"
                                                    x-text="calibratingFace ? 'Batal Kalibrasi' : '📍 Atur Mulut'"></button>
                                                <a x-show="cloudVideoUrl" x-cloak :href="cloudVideoUrl" target="_blank" rel="noopener" download
                                                    class="rounded-md border border-sky-400/35 bg-sky-500/15 px-2 py-0.5 font-bold text-sky-200 hover:bg-sky-500/25 transition">
                                                    ⬇ Unduh MP4 HD
                                                </a>
                                                <button type="button" x-show="recordedVideoUrl" x-cloak
                                                    @click="showNativeVideo = !showNativeVideo"
                                                    class="rounded-md border border-emerald-400/30 bg-emerald-500/15 px-2 py-0.5 font-bold text-emerald-200 hover:bg-emerald-500/25 transition"
                                                    x-text="showNativeVideo ? 'Mode Live Canvas' : 'Putar Video Hasil'"></button>
                                            </div>
                                        </div>

                                        {{-- Cloud Video AI Status / Progress Banner --}}
                                        <div x-show="cloudAiMessage" x-cloak
                                            class="mt-2 flex flex-wrap items-center justify-between gap-2 rounded-lg border px-2.5 py-1.5 text-[11px]"
                                            :class="cloudAiError ? 'border-rose-400/35 bg-rose-500/10 text-rose-200' : 'border-emerald-400/35 bg-emerald-500/10 text-emerald-200'">
                                            <span x-text="cloudAiMessage"></span>
                                            <button type="button" @click="cloudAiMessage = ''" class="text-xs opacity-75 hover:opacity-100">&times;</button>
                                        </div>
                                        <div x-show="falConfigured && !cloudAiMessage && !cloudVideoUrl && !cloudAiRendering" x-cloak
                                            class="mt-2 flex flex-wrap items-center justify-between gap-2 rounded-lg border border-blue-400/25 bg-blue-500/10 px-2.5 py-1.5 text-[11px] text-blue-200">
                                            <span>Saat ini menampilkan <strong>Preview Cepat</strong>. Klik <strong>⚡ Render AI HD</strong> untuk menghasilkan video MP4 presenter fotorealistik via <strong x-text="aiProviderLabel"></strong>.</span>
                                            <button type="button" @click="renderCloudAiVideo()"
                                                class="rounded-md bg-emerald-500 px-2.5 py-1 text-[10px] font-extrabold text-[#07163b] hover:bg-emerald-400 transition">
                                                ⚡ Render Sekarang
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Live Precision JSON Spec Box (shown when Video AI precision payload exists) --}}
                                <template x-if="activeResult?.precisionPayload">
                                    <div class="flex min-w-0 flex-col rounded-xl border border-white/10 bg-[#090c12] p-3">
                                        <div class="mb-2 flex items-center justify-between border-b border-white/10 pb-1.5">
                                            <span class="font-mono text-[10px] font-bold text-blue-300 uppercase">Payload Presisi Video AI</span>
                                            <span class="rounded bg-emerald-500/15 px-1.5 py-0.5 font-mono text-[9px] font-bold text-emerald-300">TERVERIFIKASI</span>
                                        </div>
                                        <pre class="max-h-72 flex-1 overflow-auto font-mono text-[10.5px] leading-relaxed text-emerald-300 scrollbar-thin"
                                            x-text="JSON.stringify(activeResult.precisionPayload, null, 2)"></pre>
                                    </div>
                                </template>
                            </div>

                            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <template x-for="step in (activeResult?.storyboard || [])" :key="step.scene">
                                    <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                                        <div class="text-[10px] font-bold tracking-wider text-amber-300 uppercase" x-text="step.scene"></div>
                                        <div class="mt-1 text-xs font-bold text-white" x-text="step.heading"></div>
                                        <p class="mt-1 text-[11px] leading-relaxed text-slate-400" x-text="step.detail"></p>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Featured Banner + Studio Feature Cards Row --}}
                        <div class="nusa-pr-featured-row mt-7">
                            {{-- Promo / Hero Feature Card (Left) --}}
                            <div class="relative overflow-hidden rounded-2xl border border-white/15 bg-gradient-to-br from-[#0f2f7d] via-[#1d4ed8] to-[#be123c] p-5">
                                <img :src="featuredSlides[slideIndex].image" :alt="featuredSlides[slideIndex].title"
                                    class="absolute inset-0 h-full w-full object-cover opacity-35 mix-blend-luminosity">
                                <div class="relative z-10 flex h-full min-h-[170px] flex-col justify-between">
                                    <div>
                                        <span class="inline-flex items-center rounded-md bg-black/45 px-2.5 py-1 text-[10px] font-extrabold tracking-wider text-amber-300 uppercase backdrop-blur">
                                            Ruang Produksi NusaTV Detik Ambon
                                        </span>
                                        <h2 class="mt-3 font-display text-xl font-bold leading-snug text-white" x-text="featuredSlides[slideIndex].title"></h2>
                                        <p class="mt-1.5 text-xs leading-relaxed text-blue-100/90" x-text="featuredSlides[slideIndex].subtitle"></p>
                                    </div>
                                    <div class="mt-4 flex items-center justify-between">
                                        <button type="button" @click="applyPrompt(featuredSlides[slideIndex].starterPrompt, 'Agen AI')"
                                            class="rounded-lg bg-white px-3 py-1.5 text-[11px] font-extrabold text-[#0b2156] hover:bg-amber-300 transition">
                                            Mulai Produksi →
                                        </button>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" @click="prevSlide()"
                                                class="flex h-7 w-7 items-center justify-center rounded-full bg-black/45 text-xs text-white hover:bg-black/70">‹</button>
                                            <button type="button" @click="nextSlide()"
                                                class="flex h-7 w-7 items-center justify-center rounded-full bg-black/45 text-xs text-white hover:bg-black/70">›</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- 6+ Studio Tool Cards Grid (Right) --}}
                            <div class="nusa-pr-studio-grid">
                                <template x-for="card in studioCards" :key="card.id">
                                    <button type="button" @click="activateStudioCard(card)"
                                        class="nusa-pr-studio-card group flex items-center gap-3 overflow-hidden rounded-2xl border border-white/10 bg-[#151820] p-2.5 text-left transition hover:border-blue-400/50 hover:bg-[#1a1f2b]">
                                        <div class="relative h-16 w-20 shrink-0 overflow-hidden rounded-xl bg-black">
                                            <img :src="card.image" :alt="card.title"
                                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-1.5">
                                                <span class="truncate text-xs font-bold text-white group-hover:text-blue-300" x-text="card.title"></span>
                                                <template x-if="card.badge">
                                                    <span class="rounded bg-sky-500/20 px-1.5 py-0.5 text-[9px] font-bold text-sky-300 uppercase" x-text="card.badge"></span>
                                                </template>
                                            </div>
                                            <p class="mt-1 line-clamp-2 text-[11px] leading-snug text-slate-400" x-text="card.subtitle"></p>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- Template Populer Section --}}
                        <div class="mt-8">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h2 class="font-display text-base font-bold text-white">Template Populer</h2>
                                    <p class="text-xs text-slate-400">Template siap pakai milik Ruang Produksi NusaTV Detik Ambon</p>
                                </div>
                                <span class="text-[11px] font-semibold text-blue-300">Klik template untuk mengisi prompt otomatis</span>
                            </div>

                            <div class="nusa-pr-tpl-grid mt-4">
                                <template x-for="tpl in popularTemplates" :key="tpl.id">
                                    <button type="button" @click="applyPrompt(tpl.prompt, tpl.tab)"
                                        class="nusa-pr-tpl-card group relative overflow-hidden rounded-2xl border border-white/10 bg-[#151820] text-left transition hover:-translate-y-0.5 hover:border-rose-400/50">
                                        <div class="aspect-[4/5] overflow-hidden bg-black">
                                            <img :src="tpl.image" :alt="tpl.title"
                                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/25 to-transparent"></div>
                                        </div>
                                        <div class="absolute inset-x-0 bottom-0 p-3">
                                            <span class="inline-block rounded bg-[#e11d48]/90 px-1.5 py-0.5 text-[9px] font-bold tracking-wider text-white uppercase" x-text="tpl.category"></span>
                                            <div class="mt-1 line-clamp-2 text-xs font-bold leading-snug text-white group-hover:text-amber-300" x-text="tpl.title"></div>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Related VOD Videos from Ruang Produksi (managed in Filament Admin) --}}
            @if ($videos->isNotEmpty())
                <div class="mt-10">
                    <h2 class="font-display text-2xl font-bold text-white">Karya Video Ruang Produksi NusaTV Detik Ambon</h2>
                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($videos as $video)
                            <a href="{{ route('videos.show', $video->slug) }}" class="group overflow-hidden rounded-2xl border border-white/10 bg-broadcast-900/80 hover:border-sky-400/50 transition">
                                <div class="relative aspect-video bg-black">
                                    <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                    <span class="absolute bottom-2.5 right-2.5 rounded bg-black/80 px-2 py-0.5 font-mono text-[11px] font-bold text-white">{{ $video->duration_label }}</span>
                                </div>
                                <div class="p-4">
                                    <h3 class="line-clamp-2 text-sm font-bold text-white group-hover:text-sky-300">{{ $video->title }}</h3>
                                    <p class="mt-1.5 line-clamp-2 text-xs text-slate-400">{{ $video->description }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Related News Articles from Ruang Produksi (managed in Filament Admin) --}}
            @if ($articles->isNotEmpty())
                <div class="mt-10">
                    <h2 class="font-display text-2xl font-bold text-white">Liputan &amp; Catatan Ruang Produksi NusaTV Detik Ambon</h2>
                    <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($articles as $article)
                            <a href="{{ route('news.show', $article->slug) }}" class="group overflow-hidden rounded-2xl border border-white/10 bg-broadcast-900/80 hover:border-crimson-500/50 transition">
                                <div class="aspect-video overflow-hidden bg-black">
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                </div>
                                <div class="p-5">
                                    <div class="text-[11px] font-bold text-crimson-400 uppercase">{{ $article->category?->name }}</div>
                                    <h3 class="mt-1.5 line-clamp-2 text-base font-bold text-white group-hover:text-gold-400 transition">{{ $article->title }}</h3>
                                    <p class="mt-2 line-clamp-2 text-xs text-slate-400">{{ $article->excerpt }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <script>
        window.nusaProductionRoom = function () {
            return {
                sidebarOpen: false,
                activeNav: 'buat',
                activeNavLabel: 'Buat',
                activeMode: 'hasilkan',
                activeComposerTab: 'Agen AI',
                promptText: '',
                autoMode: true,
                showAllSkills: false,
                selectedEngine: 'Ruang Produksi NusaTV Engine 2.0',
                referencePreview: null,
                referenceVideoUrl: null,
                referenceName: '',
                activeSessionId: null,
                activeResult: null,
                slideIndex: 0,
                canvasItems: [],
                videoPrecisionOpen: true,
                audioStudioOpen: true,
                showVideoJson: false,
                jsonCopied: false,
                previewPlaying: true,
                playbackTime: 0,
                playerDuration: 10,
                narrationEnabled: true,
                audioStatus: 'Suara Aktif',
                voiceCatalog: @json($voiceCatalog ?? []),
                selectedVoiceId: 'anchor_female_nadya',
                voiceFilter: 'all',
                voiceFilters: [
                    { id: 'all', label: 'Semua' },
                    { id: 'news_anchor', label: 'Pembaca Berita' },
                    { id: 'dubbing', label: 'Dubbing' },
                    { id: 'male', label: '♂ Laki-laki' },
                    { id: 'female', label: '♀ Perempuan' },
                    { id: 'cloned', label: '🧬 Cloning' },
                ],
                voiceRateOffset: 0,
                voicePitchOffset: 0,
                auditioningVoiceId: null,
                _auditionAudio: null,
                _voiceBlobUrl: null,
                cloneDrawerOpen: false,
                cloneSaving: false,
                cloneStatusText: '',
                isRecordingClone: false,
                recordSeconds: 0,
                _micRecorder: null,
                _micStream: null,
                _micTimer: null,
                _micChunks: [],
                cloneForm: {
                    name: '',
                    gender: 'female',
                    role: 'news_anchor',
                    audioData: null,
                    detected_pitch_hz: 210,
                    bass_db: 2.0,
                    mid_db: 1.5,
                    treble_db: 2.5,
                },
                ttsUrlBase: @json(route('production.tts', [], false)),
                voiceCloneStoreUrl: @json(route('production.voice-clone.store', [], false)),
                voiceCloneDeleteBase: '/ruang-produksi/voice-clone',
                aiGenerateUrl: @json(route('production.ai.generate', [], false)),
                aiStatusUrl: @json(route('production.ai.status', [], false)),
                csrfToken: @json(csrf_token()),
                falConfigured: @json((bool) ($falConfigured ?? false)),
                aiProvider: @json((string) ($aiProvider ?? 'aiport')),
                aiProviderLabel: @json((string) ($aiProviderLabel ?? 'AIport (aiport.id)')),
                cloudAiRendering: false,
                cloudAiMessage: '',
                cloudAiError: false,
                cloudVideoUrl: null,
                _cloudPollTimer: null,
                isExportingVideo: false,
                exportProgress: 0,
                recordedVideoUrl: null,
                showNativeVideo: false,
                _rafId: null,
                _lastTick: null,
                _sourceImg: null,
                _sourceImgReady: false,
                _sourceVideoEl: null,
                _sourceVideoReady: false,
                _audioCtx: null,
                _masterGain: null,
                _audioDest: null,
                _analyser: null,
                _freqData: null,
                _voiceAnalyser: null,
                _voiceTimeData: null,
                _voiceAudio: null,
                _voiceSource: null,
                _bedNodes: [],
                _usingBrowserTts: false,
                _smoothedVoice: 0,
                _speechSpeaking: false,
                _speechWordPulse: 0,
                calibratingFace: false,
                _frameCanvas: null,
                _faceRig: {
                    detected: false,
                    cx: 0.50,
                    mouthX: 0.50,
                    mouthY: 0.48,
                    mouthW: 0.085,
                    faceH: 0.30,
                    leftEyeX: 0.455,
                    rightEyeX: 0.545,
                    eyeY: 0.385,
                    eyeW: 0.036,
                    lipColor: 'rgb(188, 92, 96)',
                    eyelidColor: 'rgb(198, 150, 126)',
                    skinColor: 'rgb(212, 168, 144)',
                },

                newsroomPhotos: [
                    { id: 'foto-pelabuhan', title: 'Dermaga & Kapal', image: '/images/tv/program-sport-ekonomi.jpg' },
                    { id: 'foto-studio', title: 'Studio Utama Ambon', image: '/images/tv/studio-hero.jpg' },
                    { id: 'foto-teluk', title: 'Teluk Ambon & Jembatan', image: '/images/tv/program-cerita-maluku.jpg' },
                    { id: 'foto-dialog', title: 'Panel Dialog Maluku', image: '/images/tv/program-dialog-maluku.jpg' },
                    { id: 'foto-redaksi', title: 'Meja Redaksi Detik News', image: '/images/tv/program-detik-news.jpg' },
                ],

                videoPrecision: {
                    animation_mode: 'auto',
                    source_photo: {
                        type: 'newsroom_archive',
                        id: 'foto-pelabuhan',
                        title: 'Dermaga & Kapal',
                    },
                    precision: {
                        subject_lock: true,
                        focal_region: 'Subjek Utama',
                        camera_movement: 'Handheld Liputan',
                        motion_intensity: 5,
                        consistency_lock_pct: 85,
                        frame_continuity_pct: 80,
                    },
                    output: {
                        aspect_ratio: '16:9',
                        duration: '10d',
                        lower_third_overlay: true,
                    },
                    newsroom_notes: 'Pantauan Lapangan Redaksi — Akurasi visual & konteks berita',
                },

                primaryMenus: [
                    { id: 'buat', label: 'Buat', icon: '✦', mode: 'hasilkan', tab: 'Agen AI' },
                    { id: 'jelajahi', label: 'Jelajahi', icon: '◎', mode: 'hasilkan', tab: 'Agen AI' },
                    { id: 'kanvas', label: 'Kanvas', icon: '▦', badge: 'Hot', mode: 'kanvas', tab: 'Gambar AI' },
                    { id: 'studio-pemasaran', label: 'Studio Pemasaran', icon: '▤', mode: 'pemasaran', tab: 'Agen AI' },
                    { id: 'studio-drama', label: 'Studio Drama', icon: '▤', badge: 'New', mode: 'drama', tab: 'Video AI' },
                    { id: 'semua-studio', label: 'Semua Studio', icon: '⋯', badge: 'New', mode: 'hasilkan', tab: 'Agen AI' },
                ],

                toolMenus: [
                    { id: 'gambar-ai', label: 'Gambar AI', icon: '▣', mode: 'hasilkan', tab: 'Gambar AI' },
                    { id: 'video-ai', label: 'Video AI', icon: '▶', mode: 'motion', tab: 'Video AI' },
                    { id: 'audio-studio-ai', label: 'Audio Studio AI', icon: '♫', badge: 'New', mode: 'hasilkan', tab: 'Audio AI' },
                    { id: 'visual-studio-ai', label: 'Visual Studio AI', icon: '◈', badge: 'New', mode: 'hasilkan', tab: 'Gambar AI' },
                    { id: 'pembuat-ulang-video', label: 'Pembuat Ulang Video', icon: '↻', badge: 'New', mode: 'motion', tab: 'Video AI' },
                    { id: 'semua-alat', label: 'Semua Alat', icon: '⊞', mode: 'hasilkan', tab: 'Agen AI' },
                    { id: 'api-otomasi', label: 'API & Otomasi', icon: '⌘', badge: 'Hot', mode: 'hasilkan', tab: 'Agen AI' },
                    { id: 'aset-elemen', label: 'Aset dan Elemen', icon: '◫', mode: 'kanvas', tab: 'Model 3D' },
                ],

                workspaceModes: [
                    { id: 'hasilkan', label: 'Hasilkan', icon: '✦' },
                    { id: 'kanvas', label: 'Kanvas', icon: '▦' },
                    { id: 'drama', label: 'Drama', icon: '▤' },
                    { id: 'pemasaran', label: 'Pemasaran', icon: '⚑' },
                    { id: 'motion', label: 'Motion', icon: '⚡' },
                ],

                composerTabs: [
                    { id: 'Agen AI', label: 'Agen AI' },
                    { id: 'Gambar AI', label: 'Gambar AI' },
                    { id: 'Video AI', label: 'Video AI' },
                    { id: 'Audio AI', label: 'Audio AI' },
                    { id: 'Musik AI', label: 'Musik AI' },
                    { id: 'Avatar AI', label: 'Avatar AI' },
                    { id: 'Model 3D', label: 'Model 3D' },
                ],

                skills: [
                    { cmd: '/ Gaya film yang ikonik', badge: 'New' },
                    { cmd: '/ Long take sinematik', badge: 'New' },
                    { cmd: '/ Papan cerita film', badge: 'Hot' },
                    { cmd: '/ Gambar ke film', badge: null },
                    { cmd: '/ Deskripsi ekspresi mikro', badge: 'Hot' },
                    { cmd: '/ Set gambar', badge: null },
                    { cmd: '/ Naskah berita cepat', badge: 'New' },
                    { cmd: '/ Bumper siaran 24 jam', badge: null },
                    { cmd: '/ Sulih suara presenter', badge: null },
                ],

                sessions: [
                    {
                        id: 'sesi-banjir-ambon',
                        title: 'Berita Banjir Ambon',
                        tab: 'Video AI',
                        engine: 'Ruang Produksi NusaTV Engine 2.0',
                        thumb: '/images/tv/program-detik-news.jpg',
                        prompt: '/ Papan cerita film Liputan khusus situasi banjir di Kota Ambon, sudut pengambilan gambar udara dan wawancara warga terdampak untuk buletin Detik News.',
                        storyboard: [
                            { scene: 'Segmen 01 • Pembuka', heading: 'Headline & Visual Udara', detail: 'Opening grafis Ruang Produksi NusaTV Detik Ambon dengan peta lokasi terdampak di Kota Ambon.' },
                            { scene: 'Segmen 02 • Lapangan', heading: 'Laporan Reporter & Warga', detail: 'Wawancara langsung narasumber setempat dan koordinasi tim tanggap darurat Maluku.' },
                            { scene: 'Segmen 03 • Penutup', heading: 'Imbauan & Informasi Cuaca', detail: 'Ringkasan prakiraan cuaca maritim BMKG Ambon serta nomor layanan darurat.' },
                        ],
                    },
                    {
                        id: 'sesi-video-2026-12',
                        title: 'Video Generation-2026-12',
                        tab: 'Video AI',
                        engine: 'NusaTV Broadcast Pro 4K',
                        thumb: '/images/tv/studio-hero.jpg',
                        prompt: '/ Long take sinematik Bumper pembuka siaran Ruang Produksi NusaTV Detik Ambon dengan panorama Teluk Ambon, Jembatan Merah Putih, dan studio siaran modern.',
                        storyboard: [
                            { scene: 'Segmen 01 • 00:00-00:05', heading: 'Panorama Teluk Ambon', detail: 'Transisi udara sinematik matahari terbit di Jembatan Merah Putih resolusi 4K.' },
                            { scene: 'Segmen 02 • 00:05-00:10', heading: 'Masuk Studio Siaran', detail: 'Gerakan kamera mulus menuju meja berita utama Ruang Produksi NusaTV Detik Ambon.' },
                            { scene: 'Segmen 03 • 00:10-00:15', heading: 'Identitas Stasiun', detail: 'Logo NUSA TV Indonesia muncul dengan audio jingle khas Maluku.' },
                        ],
                    },
                ],

                featuredSlides: [
                    {
                        title: 'Produksi Konten Siaran Tanpa Batas',
                        subtitle: 'Rancang naskah berita, storyboard dokumenter, bumper video, audio, hingga grafis promo dalam satu meja kerja Ruang Produksi NusaTV Detik Ambon.',
                        image: '/images/tv/studio-hero.jpg',
                        starterPrompt: '/ Papan cerita film Buat konsep tayangan spesial Ruang Produksi NusaTV Detik Ambon bertema potensi bahari dan budaya Maluku.',
                    },
                    {
                        title: 'Dari Ide Naskah ke Layar 24 Jam WIT',
                        subtitle: 'Integrasi alur kerja kreatif untuk tim redaksi, produser dokumenter, dan kru studio Ambon.',
                        image: '/images/tv/program-dialog-maluku.jpg',
                        starterPrompt: '/ Gaya film yang ikonik Rancang trailer promo program prime time Dialog Maluku di Ruang Produksi NusaTV Detik Ambon.',
                    },
                ],

                studioCards: [
                    {
                        id: 'drama',
                        title: 'Studio Drama',
                        subtitle: 'Dari naskah hingga layar siaran',
                        image: '/images/tv/program-cerita-maluku.jpg',
                        tab: 'Video AI',
                        mode: 'drama',
                        prompt: '/ Papan cerita film Susun adegan drama dokumenter budaya Maluku dari naskah hingga visual layar.',
                    },
                    {
                        id: 'pemasaran',
                        title: 'Studio Pemasaran',
                        subtitle: 'Ciptakan kampanye & promo unggulan',
                        image: '/images/tv/program-bincang-ambon.jpg',
                        tab: 'Agen AI',
                        mode: 'pemasaran',
                        prompt: 'Buat konsep iklan promo UMKM Maluku dan spot promosi acara unggulan Ruang Produksi NusaTV Detik Ambon.',
                    },
                    {
                        id: 'smart-edit',
                        title: 'Smart Edit',
                        subtitle: 'Sunting setiap detail dengan presisi',
                        image: '/images/tv/program-detik-news.jpg',
                        tab: 'Video AI',
                        mode: 'motion',
                        prompt: '/ Deskripsi ekspresi mikro Optimalkan pemotongan klip liputan berita dan tata warna studio.',
                    },
                    {
                        id: 'kanvas',
                        title: 'Kanvas',
                        subtitle: 'Ruang kerja kreatif kolaboratif',
                        image: '/images/tv/studio-hero.jpg',
                        tab: 'Gambar AI',
                        mode: 'kanvas',
                        prompt: '/ Set gambar Susun moodboard visual, lower-third, dan thumbnail program untuk Ruang Produksi NusaTV Detik Ambon.',
                    },
                    {
                        id: 'remake',
                        title: 'Pembuat Ulang Video',
                        badge: 'New',
                        subtitle: 'Buat ulang video sesuai gaya siaran',
                        image: '/images/tv/program-sport-ekonomi.jpg',
                        tab: 'Video AI',
                        mode: 'motion',
                        prompt: '/ Gambar ke film Olah ulang cuplikan tayangan olahraga menjadi highlight dinamis 60 detik.',
                    },
                    {
                        id: 'edit-segmen',
                        title: 'Edit Segmen',
                        subtitle: 'Ulangi & sempurnakan momen tertentu',
                        image: '/images/tv/program-dialog-maluku.jpg',
                        tab: 'Video AI',
                        mode: 'motion',
                        prompt: '/ Long take sinematik Perbaiki transisi segmen pembuka dan penutup wawancara studio.',
                    },
                ],

                popularTemplates: [
                    {
                        id: 'tpl-1',
                        title: 'Bumper Berita Utama Detik News',
                        category: 'Berita',
                        tab: 'Video AI',
                        image: '/images/tv/program-detik-news.jpg',
                        prompt: '/ Gaya film yang ikonik Bumper pembuka berita utama Detik News di Ruang Produksi NusaTV Detik Ambon dengan grafis peta Maluku.',
                    },
                    {
                        id: 'tpl-2',
                        title: 'Set Studio Dialog Maluku',
                        category: 'Dialog',
                        tab: 'Gambar AI',
                        image: '/images/tv/program-dialog-maluku.jpg',
                        prompt: '/ Set gambar Desain latar panggung LED studio talkshow Dialog Maluku bernuansa biru maritim dan merah menyala.',
                    },
                    {
                        id: 'tpl-3',
                        title: 'Dokumenter Negeri & Bahari',
                        category: 'Dokumenter',
                        tab: 'Video AI',
                        image: '/images/tv/program-cerita-maluku.jpg',
                        prompt: '/ Long take sinematik Opening dokumenter pesona bahari Teluk Ambon, Banda Neira, dan tradisi Sasi Maluku.',
                    },
                    {
                        id: 'tpl-4',
                        title: 'Talkshow Musik & Inspirasi',
                        category: 'Hiburan',
                        tab: 'Audio AI',
                        image: '/images/tv/program-bincang-ambon.jpg',
                        prompt: 'Rancang aransemen jingle pembuka dan tata pencahayaan studio musik Ambon City of Music.',
                    },
                    {
                        id: 'tpl-5',
                        title: 'Highlight Sport Maluku',
                        category: 'Olahraga',
                        tab: 'Video AI',
                        image: '/images/tv/program-sport-ekonomi.jpg',
                        prompt: '/ Gambar ke film Paket grafis skor dan highlight pertandingan sepak bola serta tinju Maluku.',
                    },
                    {
                        id: 'tpl-6',
                        title: 'Identitas Studio 24 Jam WIT',
                        category: 'Studio',
                        tab: 'Model 3D',
                        image: '/images/tv/studio-hero.jpg',
                        prompt: '/ Papan cerita film Animasi 3D station ID Ruang Produksi NusaTV Detik Ambon untuk jeda siaran 24 jam WIT.',
                    },
                ],

                init() {
                    try {
                        const savedSessions = localStorage.getItem('nusatv_prod_sessions');
                        if (savedSessions !== null) {
                            const parsed = JSON.parse(savedSessions);
                            if (Array.isArray(parsed)) {
                                this.sessions = parsed;
                            }
                        }
                        const savedCanvas = localStorage.getItem('nusatv_prod_canvas');
                        if (savedCanvas !== null) {
                            const parsedCanvas = JSON.parse(savedCanvas);
                            if (Array.isArray(parsedCanvas)) {
                                this.canvasItems = parsedCanvas;
                            }
                        }
                    } catch (e) {}
                },

                persistSessions() {
                    try {
                        localStorage.setItem('nusatv_prod_sessions', JSON.stringify(this.sessions));
                    } catch (e) {
                        try {
                            const compact = this.sessions.map((s) => ({
                                ...s,
                                sourceVideoUrl: null,
                                thumb: (s.thumb && s.thumb.length > 60000) ? '/images/tv/studio-hero.jpg' : s.thumb,
                            }));
                            localStorage.setItem('nusatv_prod_sessions', JSON.stringify(compact));
                        } catch (e2) {}
                    }
                },

                persistCanvas() {
                    try {
                        localStorage.setItem('nusatv_prod_canvas', JSON.stringify(this.canvasItems));
                    } catch (e) {}
                },

                deleteSession(sessionId) {
                    if (!sessionId) return;
                    this.sessions = this.sessions.filter((s) => s.id !== sessionId);
                    if (this.activeSessionId === sessionId) {
                        this.activeSessionId = null;
                    }
                    if (this.activeResult && this.activeResult.id === sessionId) {
                        this.closeResult();
                    }
                    this.persistSessions();
                },

                clearAllSessions() {
                    if (!this.sessions.length) return;
                    if (!confirm('Hapus semua riwayat Sesi Generatif di sidebar?')) return;
                    this.sessions = [];
                    this.activeSessionId = null;
                    if (this.activeResult) {
                        this.closeResult();
                    }
                    this.persistSessions();
                },

                hasDuplicateSessions() {
                    const seen = new Set();
                    for (const s of this.sessions) {
                        const key = (s.title || '').trim().toLowerCase();
                        if (seen.has(key)) return true;
                        seen.add(key);
                    }
                    return false;
                },

                deduplicateSessions() {
                    const seen = new Set();
                    const unique = [];
                    for (const s of this.sessions) {
                        const key = (s.title || '').trim().toLowerCase();
                        if (!seen.has(key)) {
                            seen.add(key);
                            unique.push(s);
                        }
                    }
                    this.sessions = unique;
                    if (this.activeResult && !unique.some((s) => s.id === this.activeResult.id)) {
                        this.activeSessionId = unique[0]?.id || null;
                    }
                    this.persistSessions();
                },

                deleteCanvasItem(canvasId) {
                    if (!canvasId) return;
                    this.canvasItems = this.canvasItems.filter((c) => c.id !== canvasId);
                    this.persistCanvas();
                },

                clearAllCanvas() {
                    if (!this.canvasItems.length) return;
                    if (!confirm('Hapus semua item di Kanvas?')) return;
                    this.canvasItems = [];
                    this.persistCanvas();
                },

                displayedSkills() {
                    return this.showAllSkills ? this.skills : this.skills.slice(0, 6);
                },

                selectComposerTab(tabId) {
                    this.activeComposerTab = tabId;
                    if (tabId === 'Video AI') {
                        this.selectedEngine = 'Auto (Redaksi Smart)';
                        this.videoPrecisionOpen = true;
                        if (!this.promptText.trim()) {
                            this.promptText = 'Animasikan foto sumber secara natural dengan akurasi jurnalistik tinggi.';
                        }
                    } else if (this.selectedEngine === 'Auto (Redaksi Smart)') {
                        this.selectedEngine = 'Ruang Produksi NusaTV Engine 2.0';
                    }
                },

                selectNewsroomPhoto(photo) {
                    this.videoPrecision.source_photo = {
                        type: 'newsroom_archive',
                        id: photo.id,
                        title: photo.title,
                    };
                    this.referenceName = '';
                    this.referencePreview = null;
                },

                currentSourcePhotoImage() {
                    if (this.referencePreview) return this.referencePreview;
                    const found = this.newsroomPhotos.find((p) => p.id === this.videoPrecision.source_photo.id);
                    return found ? found.image : '/images/tv/program-sport-ekonomi.jpg';
                },

                currentComposerThumb() {
                    if (this.referencePreview) return this.referencePreview;
                    if (this.activeComposerTab === 'Video AI') {
                        return this.currentSourcePhotoImage();
                    }
                    return null;
                },

                resetVideoPrecisionPreset() {
                    this.selectedEngine = 'Auto (Redaksi Smart)';
                    this.referenceName = '';
                    this.referencePreview = null;
                    this.promptText = 'Animasikan foto sumber secara natural dengan akurasi jurnalistik tinggi.';
                    this.videoPrecision = {
                        animation_mode: 'auto',
                        source_photo: {
                            type: 'newsroom_archive',
                            id: 'foto-pelabuhan',
                            title: 'Dermaga & Kapal',
                        },
                        precision: {
                            subject_lock: true,
                            focal_region: 'Subjek Utama',
                            camera_movement: 'Handheld Liputan',
                            motion_intensity: 5,
                            consistency_lock_pct: 85,
                            frame_continuity_pct: 80,
                        },
                        output: {
                            aspect_ratio: '16:9',
                            duration: '10d',
                            lower_third_overlay: true,
                        },
                        newsroom_notes: 'Pantauan Lapangan Redaksi — Akurasi visual & konteks berita',
                    };
                },

                buildVideoPrecisionPayload() {
                    const effectivePrompt = this.promptText.trim() || 'Animasikan foto sumber secara natural dengan akurasi jurnalistik tinggi.';
                    return {
                        modality: 'Video AI',
                        engine: this.selectedEngine || 'Auto (Redaksi Smart)',
                        source_photo: {
                            type: this.videoPrecision.source_photo.type,
                            id: this.videoPrecision.source_photo.id,
                            title: this.videoPrecision.source_photo.title,
                        },
                        precision: {
                            subject_lock: Boolean(this.videoPrecision.precision.subject_lock),
                            focal_region: this.videoPrecision.precision.focal_region,
                            camera_movement: this.videoPrecision.precision.camera_movement,
                            motion_intensity: Number(this.videoPrecision.precision.motion_intensity),
                            consistency_lock_pct: Number(this.videoPrecision.precision.consistency_lock_pct),
                            frame_continuity_pct: Number(this.videoPrecision.precision.frame_continuity_pct),
                        },
                        output: {
                            aspect_ratio: this.videoPrecision.output.aspect_ratio,
                            duration: this.videoPrecision.output.duration,
                            lower_third_overlay: Boolean(this.videoPrecision.output.lower_third_overlay),
                        },
                        prompt: effectivePrompt,
                        newsroom_notes: this.videoPrecision.newsroom_notes || 'Pantauan Lapangan Redaksi — Akurasi visual & konteks berita',
                    };
                },

                async copyPrecisionJson(customPayload = null) {
                    const payload = customPayload || this.buildVideoPrecisionPayload();
                    const text = JSON.stringify(payload, null, 2);
                    try {
                        await navigator.clipboard.writeText(text);
                    } catch (e) {
                        const ta = document.createElement('textarea');
                        ta.value = text;
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                    }
                    this.jsonCopied = true;
                    setTimeout(() => {
                        this.jsonCopied = false;
                    }, 1800);
                },

                previewAspectClass(ratio) {
                    if (ratio === '9:16') return 'aspect-[9/16] max-w-[240px]';
                    if (ratio === '1:1') return 'aspect-square max-w-[340px]';
                    if (ratio === '4:5') return 'aspect-[4/5] max-w-[300px]';
                    return 'aspect-video w-full';
                },

                previewMotionClass(movement) {
                    if (!this.previewPlaying) return '';
                    switch (movement) {
                        case 'Handheld Liputan': return 'nusa-motion-handheld';
                        case 'Slow Pan Kiri-Kanan': return 'nusa-motion-pan';
                        case 'Dolly Zoom Halus': return 'nusa-motion-dolly';
                        case 'Aerial Tracking': return 'nusa-motion-aerial';
                        case 'Orbit Subjek': return 'nusa-motion-orbit';
                        default: return 'nusa-motion-static';
                    }
                },

                previewMotionStyle(intensity) {
                    const clamped = Math.max(1, Math.min(10, Number(intensity || 5)));
                    const speedSec = (13 - clamped * 0.85).toFixed(2);
                    return `animation-duration: ${speedSec}s;`;
                },

                selectNav(item) {
                    this.activeNav = item.id;
                    this.activeNavLabel = item.label;
                    if (item.mode) this.activeMode = item.mode;
                    if (item.tab) this.selectComposerTab(item.tab);
                    this.sidebarOpen = false;
                },

                selectMode(modeId) {
                    this.activeMode = modeId;
                },

                appendSkill(cmd) {
                    const current = this.promptText.trim();
                    this.promptText = current ? (cmd + ' ' + current) : (cmd + ' ');
                },

                insertAtMention() {
                    this.promptText = (this.promptText ? this.promptText + ' ' : '') + '@ElemenStudio ';
                },

                handleReferenceUpload(event) {
                    const file = event.target.files?.[0];
                    if (!file) return;
                    this.referenceName = file.name;
                    const baseTitle = file.name.replace(/\.[^/.]+$/, '');
                    const slugId = 'upload-' + baseTitle.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
                    this.videoPrecision.source_photo = {
                        type: 'uploaded_file',
                        id: slugId || 'upload-referensi',
                        title: baseTitle || file.name,
                    };
                    if (this.referenceVideoUrl) {
                        try { URL.revokeObjectURL(this.referenceVideoUrl); } catch (e) {}
                        this.referenceVideoUrl = null;
                    }
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.referencePreview = e.target?.result || null;
                        };
                        reader.readAsDataURL(file);
                    } else if (file.type.startsWith('video/')) {
                        this.referencePreview = null;
                        this.referenceVideoUrl = URL.createObjectURL(file);
                    } else {
                        this.referencePreview = null;
                    }
                },

                clearReference() {
                    this.referenceName = '';
                    this.referencePreview = null;
                    if (this.referenceVideoUrl) {
                        try { URL.revokeObjectURL(this.referenceVideoUrl); } catch (e) {}
                        this.referenceVideoUrl = null;
                    }
                    this.videoPrecision.source_photo = {
                        type: 'newsroom_archive',
                        id: 'foto-pelabuhan',
                        title: 'Dermaga & Kapal',
                    };
                },

                applyPrompt(text, tab) {
                    this.promptText = text;
                    if (tab) this.selectComposerTab(tab);
                    window.scrollTo({ top: 140, behavior: 'smooth' });
                },

                activateStudioCard(card) {
                    this.activeMode = card.mode;
                    this.selectComposerTab(card.tab);
                    this.activeNavLabel = card.title;
                    this.promptText = card.prompt;
                },

                openSession(session) {
                    this.activeSessionId = session.id;
                    this.selectComposerTab(session.tab || 'Agen AI');
                    this.promptText = session.prompt || '';
                    if (session.precisionPayload) {
                        this.selectedEngine = session.precisionPayload.engine || 'Auto (Redaksi Smart)';
                        this.videoPrecision = {
                            source_photo: { ...session.precisionPayload.source_photo },
                            precision: { ...session.precisionPayload.precision },
                            output: { ...session.precisionPayload.output },
                            newsroom_notes: session.precisionPayload.newsroom_notes,
                        };
                    }
                    this.activeResult = session;
                    this.sidebarOpen = false;
                    this.$nextTick(() => this.initResultVideoPlayer(session));
                },

                closeResult() {
                    this.stopVideoLoop();
                    this.stopAllAudio();
                    this.stopCloudPoll();
                    this.cleanupSourceVideo();
                    if (this.recordedVideoUrl && this.recordedVideoUrl.startsWith('blob:')) {
                        try { URL.revokeObjectURL(this.recordedVideoUrl); } catch (e) {}
                    }
                    this.recordedVideoUrl = null;
                    this.cloudVideoUrl = null;
                    this.cloudAiMessage = '';
                    this.cloudAiError = false;
                    this.showNativeVideo = false;
                    this.activeResult = null;
                },

                stopCloudPoll() {
                    if (this._cloudPollTimer) {
                        clearInterval(this._cloudPollTimer);
                        this._cloudPollTimer = null;
                    }
                    this.cloudAiRendering = false;
                },

                async compressImageForUpload(source) {
                    if (!source || !String(source).startsWith('data:image/')) {
                        return source || '/images/tv/studio-hero.jpg';
                    }
                    return await new Promise((resolve) => {
                        const img = new Image();
                        img.onload = () => {
                            try {
                                const maxSide = 1280;
                                let w = img.naturalWidth || 1280;
                                let h = img.naturalHeight || 720;
                                if (w > maxSide || h > maxSide) {
                                    const ratio = Math.min(maxSide / w, maxSide / h);
                                    w = Math.round(w * ratio);
                                    h = Math.round(h * ratio);
                                }
                                const c = document.createElement('canvas');
                                c.width = w;
                                c.height = h;
                                const ctx = c.getContext('2d');
                                ctx.drawImage(img, 0, 0, w, h);
                                resolve(c.toDataURL('image/jpeg', 0.86));
                            } catch (e) {
                                resolve(source);
                            }
                        };
                        img.onerror = () => resolve(source);
                        img.src = source;
                    });
                },

                async renderCloudAiVideo() {
                    if (!this.activeResult || this.cloudAiRendering) return;

                    this.stopCloudPoll();
                    this.cloudAiError = false;
                    this.cloudAiRendering = true;
                    this.cloudAiMessage = `Menyiapkan foto & naskah untuk API Video AI (${this.aiProviderLabel})...`;

                    const payload = this.activeResult.precisionPayload;
                    const compactImage = await this.compressImageForUpload(this.activeResult.thumb || '/images/tv/studio-hero.jpg');
                    const body = {
                        prompt: this.cleanNewsScript(this.activeResult.prompt) || 'Animasikan foto sumber secara natural dengan akurasi jurnalistik tinggi.',
                        image_source: compactImage,
                        animation_mode: this.resolvedAnimationMode(),
                        aspect_ratio: payload?.output?.aspect_ratio || '16:9',
                        duration: payload?.output?.duration || '5d',
                        camera_movement: payload?.precision?.camera_movement || 'Handheld Liputan',
                        focal_region: payload?.precision?.focal_region || 'Subjek Utama',
                        voice_id: this.selectedVoiceId,
                        voice_rate: Number(this.voiceRateOffset || 0),
                        voice_pitch: Number(this.voicePitchOffset || 0),
                    };

                    try {
                        this.cloudAiMessage = `Mengunggah foto & mengirim permintaan render ke ${this.aiProviderLabel}...`;
                        const res = await fetch(this.aiGenerateUrl, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                            },
                            body: JSON.stringify(body),
                        });

                        let data = null;
                        const rawText = await res.text();
                        try {
                            data = JSON.parse(rawText);
                        } catch (parseErr) {
                            this.cloudAiRendering = false;
                            this.cloudAiError = true;
                            this.cloudAiMessage = `Server merespons HTTP ${res.status} (bukan JSON). Silakan refresh halaman (Ctrl+F5) lalu coba lagi.`;
                            return;
                        }

                        if (!res.ok || !data || !data.ok) {
                            this.cloudAiRendering = false;
                            this.cloudAiError = true;
                            if (res.status === 419) {
                                this.cloudAiMessage = 'Sesi halaman kedaluwarsa (HTTP 419). Silakan refresh halaman (F5) lalu klik Render AI HD lagi.';
                            } else if (data && data.message) {
                                this.cloudAiMessage = data.message;
                            } else if (data && data.errors) {
                                const firstErr = Object.values(data.errors).flat()[0];
                                this.cloudAiMessage = `Validasi gagal (HTTP ${res.status}): ${firstErr || 'Periksa input Anda.'}`;
                            } else {
                                this.cloudAiMessage = `Gagal memulai render Video AI (HTTP ${res.status}).`;
                            }
                            return;
                        }

                        if (!data.status_url || !data.response_url) {
                            this.cloudAiRendering = false;
                            this.cloudAiError = true;
                            this.cloudAiMessage = `Antrean ${this.aiProviderLabel} tidak mengembalikan URL status.`;
                            return;
                        }

                        const modeText = data.mode === 'presenter' ? 'Presenter' : 'Foto ke Video';
                        const durInfo = data.duration ? ` • ${data.duration}d` : '';
                        this.cloudAiMessage = `⏳ Antrean Video AI (${this.aiProviderLabel} • ${modeText} • ${data.model}${durInfo}) sedang diproses...`;

                        const statusUrl = data.status_url;
                        const responseUrl = data.response_url;
                        let attempts = 0;

                        this._cloudPollTimer = setInterval(async () => {
                            attempts++;
                            if (attempts > 90 || !this.activeResult) {
                                this.stopCloudPoll();
                                if (this.activeResult) {
                                    this.cloudAiError = true;
                                    this.cloudAiMessage = 'Waktu tunggu render Video AI habis. Silakan coba lagi.';
                                }
                                return;
                            }

                            try {
                                const q = new URLSearchParams({ status_url: statusUrl, response_url: responseUrl });
                                const pollRes = await fetch(`${this.aiStatusUrl}?${q.toString()}`, {
                                    headers: { 'Accept': 'application/json' },
                                });
                                const pollData = await pollRes.json();

                                if (!pollData.ok || pollData.status === 'FAILED') {
                                    this.stopCloudPoll();
                                    this.cloudAiError = true;
                                    this.cloudAiMessage = pollData.message || `Render Video AI gagal di server ${this.aiProviderLabel}.`;
                                    return;
                                }

                                if (pollData.status === 'COMPLETED' && pollData.video_url) {
                                    this.stopCloudPoll();
                                    this.stopAllAudio();
                                    this.cloudAiError = false;
                                    this.cloudVideoUrl = pollData.video_url;
                                    this.recordedVideoUrl = pollData.video_url;
                                    this.showNativeVideo = true;
                                    this.cloudAiMessage = '✓ Video AI HD (MP4) selesai dirender dan siap diputar / diunduh!';

                                    this.$nextTick(() => {
                                        if (this.$refs.recordedVideoEl) {
                                            this.$refs.recordedVideoEl.muted = false;
                                            this.$refs.recordedVideoEl.currentTime = 0;
                                            this.$refs.recordedVideoEl.play().catch(() => {});
                                        }
                                    });
                                } else {
                                    const pos = pollData.queue_position !== null && pollData.queue_position !== undefined
                                        ? ` (Antrean #${pollData.queue_position})`
                                        : '';
                                    const logTxt = pollData.log ? ` — ${pollData.log}` : '';
                                    this.cloudAiMessage = `⏳ Merender Video AI HD [${pollData.status}]${pos}${logTxt}`;
                                }
                            } catch (err) {
                                // Keep polling on brief transient network hiccup
                            }
                        }, 3500);
                    } catch (e) {
                        this.cloudAiRendering = false;
                        this.cloudAiError = true;
                        this.cloudAiMessage = 'Gagal terhubung ke server Ruang Produksi. Periksa koneksi Anda.';
                    }
                },

                cleanupSourceVideo() {
                    if (this._sourceVideoEl) {
                        try {
                            this._sourceVideoEl.pause();
                            this._sourceVideoEl.removeAttribute('src');
                            this._sourceVideoEl.load();
                        } catch (e) {}
                        this._sourceVideoEl = null;
                        this._sourceVideoReady = false;
                    }
                },

                ensureAudioContext() {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return null;
                    if (!this._audioCtx) {
                        const ctx = new AudioCtx();
                        const master = ctx.createGain();
                        master.gain.value = this.narrationEnabled ? 1.0 : 0.0;

                        const analyser = ctx.createAnalyser();
                        analyser.fftSize = 64;
                        analyser.smoothingTimeConstant = 0.78;

                        const dest = ctx.createMediaStreamDestination();

                        master.connect(analyser);
                        analyser.connect(ctx.destination);
                        analyser.connect(dest);

                        this._audioCtx = ctx;
                        this._masterGain = master;
                        this._analyser = analyser;
                        this._freqData = new Uint8Array(analyser.frequencyBinCount);
                        this._audioDest = dest;
                    }
                    if (this._audioCtx.state === 'suspended') {
                        this._audioCtx.resume().catch(() => {});
                    }
                    if (this._masterGain) {
                        this._masterGain.gain.setTargetAtTime(this.narrationEnabled ? 1.0 : 0.0, this._audioCtx.currentTime, 0.04);
                    }
                    return this._audioCtx;
                },

                playBroadcastChimeAndBed() {
                    const ctx = this.ensureAudioContext();
                    if (!ctx || !this._masterGain) return;
                    this.stopNewsBed();

                    const now = ctx.currentTime;
                    // Crisp 3-note NUSA TV broadcast intro chime (E5 -> G#5 -> B5)
                    const notes = [659.25, 830.61, 987.77];
                    notes.forEach((freq, i) => {
                        const osc = ctx.createOscillator();
                        const g = ctx.createGain();
                        osc.type = 'triangle';
                        osc.frequency.setValueAtTime(freq, now + i * 0.12);
                        g.gain.setValueAtTime(0.0001, now + i * 0.12);
                        g.gain.exponentialRampToValueAtTime(0.11, now + i * 0.12 + 0.02);
                        g.gain.exponentialRampToValueAtTime(0.0001, now + i * 0.12 + 0.55);
                        osc.connect(g);
                        g.connect(this._masterGain);
                        osc.start(now + i * 0.12);
                        osc.stop(now + i * 0.12 + 0.6);
                    });

                    // Subtle low-volume broadcast studio ambient bed so audio is always rich & exportable
                    const bedFreqs = [130.81, 196.00, 246.94];
                    bedFreqs.forEach((freq) => {
                        const osc = ctx.createOscillator();
                        const filter = ctx.createBiquadFilter();
                        const g = ctx.createGain();
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(freq, now);
                        filter.type = 'lowpass';
                        filter.frequency.setValueAtTime(420, now);
                        g.gain.setValueAtTime(0.0001, now);
                        g.gain.linearRampToValueAtTime(0.022, now + 0.6);
                        osc.connect(filter);
                        filter.connect(g);
                        g.connect(this._masterGain);
                        osc.start(now);
                        this._bedNodes.push({ osc, g });
                    });
                },

                stopNewsBed() {
                    if (!this._bedNodes.length) return;
                    const now = this._audioCtx ? this._audioCtx.currentTime : 0;
                    this._bedNodes.forEach(({ osc, g }) => {
                        try {
                            if (this._audioCtx) {
                                g.gain.cancelScheduledValues(now);
                                g.gain.setTargetAtTime(0.0001, now, 0.05);
                            }
                            osc.stop(now + 0.15);
                        } catch (e) {}
                    });
                    this._bedNodes = [];
                },

                stopAllAudio() {
                    this.stopNewsBed();
                    this.stopBrowserSpeech();
                    if (this._voiceAudio) {
                        try {
                            this._voiceAudio.pause();
                            this._voiceAudio.currentTime = 0;
                        } catch (e) {}
                    }
                    this._usingBrowserTts = false;
                },

                filteredVoices() {
                    const list = Array.isArray(this.voiceCatalog) ? this.voiceCatalog : [];
                    if (this.voiceFilter === 'news_anchor') return list.filter((v) => v.role === 'news_anchor');
                    if (this.voiceFilter === 'dubbing') return list.filter((v) => v.role === 'dubbing');
                    if (this.voiceFilter === 'male') return list.filter((v) => v.gender === 'male');
                    if (this.voiceFilter === 'female') return list.filter((v) => v.gender === 'female');
                    if (this.voiceFilter === 'cloned') return list.filter((v) => v.is_cloned);
                    return list;
                },

                currentVoice() {
                    const list = Array.isArray(this.voiceCatalog) ? this.voiceCatalog : [];
                    return list.find((v) => v.id === this.selectedVoiceId) || list[0] || {
                        id: 'anchor_female_nadya',
                        name: 'Nadya Latuconsina',
                        gender: 'female',
                        gender_label: 'Perempuan',
                        role: 'news_anchor',
                        role_label: 'Pembaca Berita',
                        fallback_rate: 1.0,
                        fallback_pitch: 1.0,
                    };
                },

                selectVoice(voiceId) {
                    this.selectedVoiceId = voiceId;
                    if (this.activeResult && !this._sourceVideoEl && this.narrationEnabled && this.previewPlaying) {
                        this.loadAndPlayVoiceover(this.activeResult.prompt || '', 0);
                    }
                },

                switchLiveVoice(voiceId) {
                    this.selectedVoiceId = voiceId;
                    if (this.activeResult) {
                        this.activeResult.voiceId = voiceId;
                        if (!this._sourceVideoEl) {
                            this.playbackTime = 0;
                            this.narrationEnabled = true;
                            this.previewPlaying = true;
                            this.loadAndPlayVoiceover(this.activeResult.prompt || '', 0);
                        }
                    }
                },

                buildTtsUrl(cleanScript, voiceId = null) {
                    const vId = voiceId || this.selectedVoiceId || 'anchor_female_nadya';
                    const q = new URLSearchParams({
                        text: cleanScript,
                        voice: vId,
                        rate: String(Number(this.voiceRateOffset || 0)),
                        pitch: String(Number(this.voicePitchOffset || 0)),
                    });
                    return `${this.ttsUrlBase}?${q.toString()}`;
                },

                applyFallbackVocalShaping(audio, ctx, srcNode, voice, isFallbackEngine, engineName = '') {
                    const vAnalyser = ctx.createAnalyser();
                    vAnalyser.fftSize = 256;
                    vAnalyser.smoothingTimeConstant = 0.45;

                    // If Neural Voice Clone from fal.ai Chatterbox succeeded, play raw untouched neural audio
                    if (engineName === 'fal-voice-clone') {
                        try {
                            audio.preservesPitch = true;
                            audio.playbackRate = 1.0;
                        } catch (e) {}
                        srcNode.connect(vAnalyser);
                        vAnalyser.connect(this._masterGain);
                        return vAnalyser;
                    }

                    // 1) Playback pitch/rate shaping (strictly natural bounds — never slow-motion or robotic)
                    if (isFallbackEngine) {
                        const pitchRatio = Number(voice.fallback_pitch || 1.0) * (1 + Number(this.voicePitchOffset || 0) * 0.005);
                        const clampedPitch = Math.max(0.82, Math.min(1.16, pitchRatio));
                        try {
                            audio.preservesPitch = false;
                            audio.mozPreservesPitch = false;
                            audio.webkitPreservesPitch = false;
                            audio.playbackRate = clampedPitch;
                        } catch (e) {}
                    } else {
                        try {
                            audio.preservesPitch = true;
                            audio.playbackRate = 1.0;
                        } catch (e) {}
                    }

                    // 2) Broadcast Studio Mastering DSP Chain
                    // Clean microphone & vocal-tract EQ so EVERY male & female voice sounds natural, pleasant & clearly distinct
                    const profile = voice.dsp_profile || 'anchor_warm';
                    const bassDb = Number(voice.bass_db ?? (voice.gender === 'male' ? 3.0 : 1.0));
                    const midDb = Number(voice.mid_db ?? 1.5);
                    const trebleDb = Number(voice.treble_db ?? 1.5);

                    const hp = ctx.createBiquadFilter();
                    hp.type = 'highpass';
                    hp.frequency.value = profile === 'field_reporter'
                        ? 210
                        : (profile === 'sport_energy' ? 125 : (profile === 'bright_youth' ? 150 : (profile === 'senior_elder' ? 58 : 75)));

                    const lowShelf = ctx.createBiquadFilter();
                    lowShelf.type = 'lowshelf';
                    lowShelf.frequency.value = profile === 'senior_elder'
                        ? 112
                        : (profile === 'cinema_warm' ? 130 : (voice.gender === 'male' ? 148 : 210));
                    lowShelf.gain.value = bassDb;

                    // Anti-mud boxiness notch (380-480 Hz) so male dubbing voices sound clean like a Neumann studio mic
                    const mudCut = ctx.createBiquadFilter();
                    mudCut.type = 'peaking';
                    mudCut.frequency.value = profile === 'senior_elder' ? 460 : (profile === 'cinema_warm' ? 410 : 380);
                    mudCut.Q.value = 1.4;
                    mudCut.gain.value = profile === 'senior_elder'
                        ? -2.5
                        : (profile === 'cinema_warm' ? -2.2 : (profile === 'baritone_anchor' ? -1.4 : (profile === 'velvet_promo' ? -1.5 : 0)));

                    // Vocal presence / character formant band
                    const midPeak = ctx.createBiquadFilter();
                    midPeak.type = 'peaking';
                    midPeak.frequency.value = profile === 'field_reporter'
                        ? 2200
                        : (profile === 'sport_energy'
                            ? 2450
                            : (profile === 'cinema_warm'
                                ? 3200
                                : (profile === 'senior_elder'
                                    ? 270
                                    : (profile === 'velvet_promo' ? 1400 : 2800))));
                    midPeak.Q.value = profile === 'field_reporter' ? 1.8 : (profile === 'senior_elder' ? 1.2 : 1.1);
                    midPeak.gain.value = midDb;

                    const highShelf = ctx.createBiquadFilter();
                    highShelf.type = 'highshelf';
                    highShelf.frequency.value = profile === 'senior_elder'
                        ? 4200
                        : (profile === 'bright_youth' ? 4400 : (profile === 'sport_energy' ? 5200 : 5800));
                    highShelf.gain.value = trebleDb;

                    const comp = ctx.createDynamicsCompressor();
                    comp.threshold.value = -18;
                    comp.knee.value = 20;
                    comp.ratio.value = profile === 'field_reporter' ? 4.2 : (profile === 'sport_energy' ? 3.5 : 2.6);

                    srcNode.connect(hp);
                    hp.connect(lowShelf);
                    lowShelf.connect(mudCut);
                    mudCut.connect(midPeak);
                    midPeak.connect(highShelf);
                    highShelf.connect(comp);
                    comp.connect(vAnalyser);
                    vAnalyser.connect(this._masterGain);
                    return vAnalyser;
                },

                async analyzeAudioSampleBlob(blob) {
                    const fallback = {
                        detected_pitch_hz: this.cloneForm.gender === 'male' ? 125 : 215,
                        bass_db: this.cloneForm.gender === 'male' ? 6.0 : 1.5,
                        mid_db: 1.5,
                        treble_db: this.cloneForm.gender === 'male' ? 1.0 : 3.0,
                    };
                    try {
                        const arrayBuf = await blob.arrayBuffer();
                        const AudioCtx = window.AudioContext || window.webkitAudioContext;
                        if (!AudioCtx) return fallback;
                        const tmpCtx = new AudioCtx();
                        const audioBuf = await tmpCtx.decodeAudioData(arrayBuf.slice(0));
                        const channel = audioBuf.getChannelData(0);
                        const sr = audioBuf.sampleRate;

                        // Estimate F0 pitch across voiced windows using autocorrelation
                        const winSize = 2048;
                        const minLag = Math.floor(sr / 340);
                        const maxLag = Math.floor(sr / 75);
                        const pitches = [];

                        for (let offset = 0; offset + winSize < channel.length && pitches.length < 24; offset += Math.floor(sr * 0.18)) {
                            let rms = 0;
                            for (let i = 0; i < winSize; i++) rms += channel[offset + i] * channel[offset + i];
                            rms = Math.sqrt(rms / winSize);
                            if (rms < 0.02) continue;

                            let bestLag = -1;
                            let bestCorr = 0;
                            for (let lag = minLag; lag <= maxLag; lag++) {
                                let corr = 0;
                                for (let i = 0; i < winSize - lag; i += 2) {
                                    corr += channel[offset + i] * channel[offset + i + lag];
                                }
                                if (corr > bestCorr) {
                                    bestCorr = corr;
                                    bestLag = lag;
                                }
                            }
                            if (bestLag > 0) {
                                pitches.push(sr / bestLag);
                            }
                        }

                        // Compute simple spectral warmth (zero-crossing rate proxy for brightness vs bass)
                        let zcr = 0;
                        const sampleLen = Math.min(channel.length, sr * 4);
                        for (let i = 1; i < sampleLen; i++) {
                            if ((channel[i] >= 0 && channel[i - 1] < 0) || (channel[i] < 0 && channel[i - 1] >= 0)) zcr++;
                        }
                        const zcrRate = zcr / Math.max(1, sampleLen / sr);

                        try { await tmpCtx.close(); } catch (e) {}

                        pitches.sort((a, b) => a - b);
                        const medianPitch = pitches.length
                            ? Math.round(pitches[Math.floor(pitches.length / 2)])
                            : fallback.detected_pitch_hz;

                        const detectedGender = medianPitch < 165 ? 'male' : 'female';
                        this.cloneForm.gender = detectedGender;

                        const bassDb = Number(Math.max(-4, Math.min(10, (190 - medianPitch) * 0.08 + 2.5)).toFixed(1));
                        const trebleDb = Number(Math.max(-3, Math.min(7, (zcrRate - 1200) * 0.002 + 2.0)).toFixed(1));
                        const midDb = Number(Math.max(-2, Math.min(5, 2.0)).toFixed(1));

                        return {
                            detected_pitch_hz: Math.max(75, Math.min(340, medianPitch)),
                            bass_db: bassDb,
                            mid_db: midDb,
                            treble_db: trebleDb,
                        };
                    } catch (e) {
                        return fallback;
                    }
                },

                blobToDataUrl(blob) {
                    return new Promise((resolve, reject) => {
                        const r = new FileReader();
                        r.onload = () => resolve(r.result);
                        r.onerror = reject;
                        r.readAsDataURL(blob);
                    });
                },

                async handleCloneFileUpload(event) {
                    const file = event.target.files?.[0];
                    if (!file) return;
                    if (file.size > 5 * 1024 * 1024) {
                        this.cloneStatusText = '✗ Ukuran file sampel maksimal 5 MB (durasi ideal 5–30 detik).';
                        return;
                    }
                    this.cloneStatusText = '⏳ Menganalisis frekuensi & karakter vokal sampel suara...';
                    if (!this.cloneForm.name.trim()) {
                        this.cloneForm.name = file.name.replace(/\.[^/.]+$/, '').slice(0, 40);
                    }
                    const metrics = await this.analyzeAudioSampleBlob(file);
                    const dataUrl = await this.blobToDataUrl(file);
                    this.cloneForm.audioData = dataUrl;
                    this.cloneForm.detected_pitch_hz = metrics.detected_pitch_hz;
                    this.cloneForm.bass_db = metrics.bass_db;
                    this.cloneForm.mid_db = metrics.mid_db;
                    this.cloneForm.treble_db = metrics.treble_db;
                    this.cloneStatusText = `✓ Sampel siap (${file.name}) • Pitch Terdeteksi: ${metrics.detected_pitch_hz} Hz (${this.cloneForm.gender === 'male' ? 'Laki-laki' : 'Perempuan'}) • Bass ${metrics.bass_db}dB / Treble ${metrics.treble_db}dB`;
                },

                async toggleMicRecording() {
                    if (this.isRecordingClone) {
                        if (this._micRecorder && this._micRecorder.state !== 'inactive') {
                            this._micRecorder.stop();
                        }
                        if (this._micTimer) {
                            clearInterval(this._micTimer);
                            this._micTimer = null;
                        }
                        this.isRecordingClone = false;
                        return;
                    }

                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        this.cloneStatusText = '✗ Browser tidak mendukung perekaman mikrofon (pastikan akses HTTPS).';
                        return;
                    }

                    try {
                        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                        this._micStream = stream;
                        this._micChunks = [];
                        const recorder = new MediaRecorder(stream);
                        this._micRecorder = recorder;

                        recorder.ondataavailable = (ev) => {
                            if (ev.data && ev.data.size > 0) this._micChunks.push(ev.data);
                        };
                        recorder.onstop = async () => {
                            stream.getTracks().forEach((tr) => tr.stop());
                            const blob = new Blob(this._micChunks, { type: recorder.mimeType || 'audio/webm' });
                            this.cloneStatusText = '⏳ Menganalisis rekaman mikrofon...';
                            const metrics = await this.analyzeAudioSampleBlob(blob);
                            const dataUrl = await this.blobToDataUrl(blob);
                            this.cloneForm.audioData = dataUrl;
                            this.cloneForm.detected_pitch_hz = metrics.detected_pitch_hz;
                            this.cloneForm.bass_db = metrics.bass_db;
                            this.cloneForm.mid_db = metrics.mid_db;
                            this.cloneForm.treble_db = metrics.treble_db;
                            if (!this.cloneForm.name.trim()) {
                                this.cloneForm.name = 'Suara Rekaman ' + new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                            }
                            this.cloneStatusText = `✓ Rekaman ${this.recordSeconds} detik teranalisis • Pitch: ${metrics.detected_pitch_hz} Hz (${this.cloneForm.gender === 'male' ? 'Laki-laki' : 'Perempuan'})`;
                        };

                        this.recordSeconds = 0;
                        this.isRecordingClone = true;
                        this.cloneStatusText = '🎙 Sedang merekam suara sampel... Bacakan 1–2 kalimat dengan jelas lalu klik Stop Rekam.';
                        recorder.start(250);
                        this._micTimer = setInterval(() => {
                            this.recordSeconds++;
                            if (this.recordSeconds >= 20) {
                                this.toggleMicRecording();
                            }
                        }, 1000);
                    } catch (e) {
                        this.cloneStatusText = '✗ Izin mikrofon ditolak browser. Gunakan tombol Unggah Sampel Audio sebagai alternatif.';
                    }
                },

                async saveClonedVoiceProfile() {
                    if (!this.cloneForm.audioData) {
                        this.cloneStatusText = '✗ Unggah file sampel suara atau rekam lewat mikrofon terlebih dahulu.';
                        return;
                    }
                    const name = (this.cloneForm.name || '').trim() || 'Suara Kloning NusaTV';
                    this.cloneSaving = true;
                    this.cloneStatusText = '⏳ Menyimpan profil cloning suara ke Ruang Produksi...';

                    try {
                        const res = await fetch(this.voiceCloneStoreUrl, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                            },
                            body: JSON.stringify({
                                name: name,
                                gender: this.cloneForm.gender,
                                role: this.cloneForm.role,
                                audio_data: this.cloneForm.audioData,
                                detected_pitch_hz: this.cloneForm.detected_pitch_hz,
                                bass_db: this.cloneForm.bass_db,
                                mid_db: this.cloneForm.mid_db,
                                treble_db: this.cloneForm.treble_db,
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            this.cloneSaving = false;
                            this.cloneStatusText = '✗ ' + (data.message || 'Gagal menyimpan profil cloning suara.');
                            return;
                        }

                        if (Array.isArray(data.catalog)) {
                            this.voiceCatalog = data.catalog;
                        }
                        this.selectedVoiceId = data.voice.id;
                        this.voiceFilter = 'all';
                        this.cloneSaving = false;
                        this.cloneForm.name = '';
                        this.cloneForm.audioData = null;
                        this.cloneStatusText = `✓ Profil cloning "${data.voice.name}" berhasil disimpan & aktif! Memutar tes suara...`;
                        this.auditionVoice(data.voice);
                    } catch (e) {
                        this.cloneSaving = false;
                        this.cloneStatusText = '✗ Gagal menyimpan profil cloning suara. Refresh halaman lalu coba lagi.';
                    }
                },

                async deleteClonedVoice(voiceId) {
                    if (!confirm('Hapus profil cloning suara ini?')) return;
                    try {
                        const res = await fetch(`${this.voiceCloneDeleteBase}/${encodeURIComponent(voiceId)}`, {
                            method: 'DELETE',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                            },
                        });
                        const data = await res.json();
                        if (data.ok && Array.isArray(data.catalog)) {
                            this.voiceCatalog = data.catalog;
                            if (this.selectedVoiceId === voiceId) {
                                this.selectedVoiceId = 'anchor_female_nadya';
                            }
                        }
                    } catch (e) {}
                },

                async auditionVoice(voice) {
                    if (!voice) return;
                    this.selectedVoiceId = voice.id;
                    if (this._auditionAudio) {
                        try { this._auditionAudio.pause(); } catch (e) {}
                    }
                    this.auditioningVoiceId = voice.id;

                    const sampleText = voice.role === 'news_anchor'
                        ? `Pemirsa, bersama saya ${voice.name}, inilah berita aktual dari Ruang Produksi NusaTV Detik Ambon.`
                        : `Halo, saya ${voice.name}, pengisi suara dubbing Ruang Produksi NusaTV Detik Ambon siap mengisi narasi Anda.`;

                    try {
                        const ctx = this.ensureAudioContext();
                        const res = await fetch(this.buildTtsUrl(sampleText, voice.id), { credentials: 'same-origin' });
                        if (!res.ok) throw new Error('TTS unavailable');
                        const engine = res.headers.get('X-TTS-Engine') || 'edge-neural';
                        const blob = await res.blob();
                        const blobUrl = URL.createObjectURL(blob);

                        const audio = new Audio(blobUrl);
                        this._auditionAudio = audio;
                        if (ctx && this._masterGain) {
                            try {
                                const src = ctx.createMediaElementSource(audio);
                                this.applyFallbackVocalShaping(audio, ctx, src, voice, engine === 'google-fallback', engine);
                            } catch (e) {}
                        }
                        audio.onended = () => {
                            URL.revokeObjectURL(blobUrl);
                            if (this.auditioningVoiceId === voice.id) this.auditioningVoiceId = null;
                        };
                        audio.onerror = () => {
                            URL.revokeObjectURL(blobUrl);
                            if (this.auditioningVoiceId === voice.id) this.auditioningVoiceId = null;
                        };
                        await audio.play();
                    } catch (e) {
                        this.auditioningVoiceId = null;
                        this.fallbackBrowserSpeech(sampleText, voice);
                    }
                },

                async loadAndPlayVoiceover(scriptText, startAt = 0) {
                    const cleanScript = this.cleanNewsScript(scriptText);
                    if (!cleanScript) return;

                    const voice = this.currentVoice();
                    const ctx = this.ensureAudioContext();
                    this.stopBrowserSpeech();

                    if (this._voiceAudio) {
                        try {
                            this._voiceAudio.pause();
                            this._voiceAudio.onended = null;
                            this._voiceAudio.onerror = null;
                            this._voiceAudio.onloadedmetadata = null;
                            this._voiceAudio.oncanplay = null;
                        } catch (e) {}
                    }
                    if (this._voiceBlobUrl) {
                        try { URL.revokeObjectURL(this._voiceBlobUrl); } catch (e) {}
                        this._voiceBlobUrl = null;
                    }

                    this._usingBrowserTts = false;
                    this.audioStatus = 'Memuat Suara...';

                    try {
                        const res = await fetch(this.buildTtsUrl(cleanScript, voice.id), { credentials: 'same-origin' });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const engine = res.headers.get('X-TTS-Engine') || 'edge-neural';
                        const blob = await res.blob();
                        if (!this.activeResult) return;

                        const blobUrl = URL.createObjectURL(blob);
                        this._voiceBlobUrl = blobUrl;

                        const audio = new Audio();
                        audio.preload = 'auto';
                        audio.src = blobUrl;
                        this._voiceAudio = audio;

                        const isFallback = engine === 'google-fallback';
                        if (ctx && this._masterGain) {
                            try {
                                const src = ctx.createMediaElementSource(audio);
                                const vAnalyser = this.applyFallbackVocalShaping(audio, ctx, src, voice, isFallback, engine);
                                this._voiceSource = src;
                                this._voiceAnalyser = vAnalyser;
                                this._voiceTimeData = new Uint8Array(vAnalyser.fftSize);
                            } catch (e) {}
                        }

                        audio.onloadedmetadata = () => {
                            if (Number.isFinite(audio.duration) && audio.duration > 1) {
                                const effRate = audio.playbackRate || 1.0;
                                const targetDur = Math.ceil(audio.duration / effRate) + 1;
                                if (targetDur > this.playerDuration) {
                                    this.playerDuration = Math.min(60, targetDur);
                                }
                            }
                            if (startAt > 0 && startAt < (audio.duration || 0)) {
                                try { audio.currentTime = startAt; } catch (e) {}
                            }
                        };

                        audio.oncanplay = () => {
                            audio.oncanplay = null;
                            if (!this.activeResult || !this.previewPlaying || !this.narrationEnabled) return;
                            this.audioStatus = voice.name.split(' ')[0] + (voice.gender === 'male' ? ' ♂' : ' ♀');
                            audio.play().catch(() => {
                                this.fallbackBrowserSpeech(cleanScript, voice);
                            });
                        };

                        audio.onerror = () => {
                            if (!this.activeResult || !this.narrationEnabled) return;
                            this.fallbackBrowserSpeech(cleanScript, voice);
                        };

                        audio.load();
                        if (this.previewPlaying && this.narrationEnabled) {
                            audio.play().then(() => {
                                this.audioStatus = voice.name.split(' ')[0] + (voice.gender === 'male' ? ' ♂' : ' ♀');
                            }).catch(() => {});
                        }
                    } catch (e) {
                        if (!this.activeResult || !this.narrationEnabled) return;
                        this.fallbackBrowserSpeech(cleanScript, voice);
                    }
                },

                fallbackBrowserSpeech(cleanScript, voiceOverride = null) {
                    if (!('speechSynthesis' in window) || !cleanScript) {
                        this.audioStatus = 'Audio Studio';
                        return;
                    }
                    const voice = voiceOverride || this.currentVoice();
                    this._usingBrowserTts = true;
                    this.audioStatus = voice.name.split(' ')[0] + (voice.gender === 'male' ? ' ♂' : ' ♀');
                    this.stopBrowserSpeech();

                    const speakChunks = () => {
                        const voices = window.speechSynthesis.getVoices() || [];
                        const idVoices = voices.filter((v) => /id[-_]ID/i.test(v.lang) || /indonesia/i.test(v.name));
                        const genderHint = voice.gender === 'male' ? /(ardi|male|pria|andika|gandhi)/i : /(gadis|female|wanita|damayanti|siti)/i;
                        const idVoice = idVoices.find((v) => genderHint.test(v.name)) || idVoices[0] || voices[0] || null;

                        const parts = cleanScript.match(/[^.!?]+[.!?]*/g) || [cleanScript];
                        parts.forEach((part, idx) => {
                            const trimmed = part.trim();
                            if (!trimmed) return;
                            const utter = new SpeechSynthesisUtterance(trimmed);
                            utter.lang = 'id-ID';
                            if (idVoice) utter.voice = idVoice;
                            const baseFallbackRate = Number(voice.fallback_rate || (voice.role === 'dubbing' ? 0.93 : 1.0));
                            utter.rate = Math.max(0.84, Math.min(1.18, baseFallbackRate + Number(this.voiceRateOffset || 0) * 0.006));
                            const profilePitchMap = {
                                baritone_anchor: 0.94,
                                sport_energy: 1.06,
                                cinema_warm: 0.89,
                                senior_elder: 0.83,
                                anchor_warm: 0.98,
                                field_reporter: 1.08,
                                velvet_promo: 0.92,
                                bright_youth: 1.14,
                            };
                            const basePitch = profilePitchMap[voice.dsp_profile] ?? (voice.gender === 'male' ? 0.90 : 1.02);
                            utter.pitch = Math.max(0.78, Math.min(1.22, basePitch + Number(this.voicePitchOffset || 0) * 0.01));
                            utter.onstart = () => {
                                this._speechSpeaking = true;
                                this._speechWordPulse = 0.9;
                            };
                            utter.onboundary = () => {
                                this._speechSpeaking = true;
                                this._speechWordPulse = 1.0;
                            };
                            utter.onend = () => {
                                if (idx === parts.length - 1) {
                                    this._speechSpeaking = false;
                                }
                            };
                            utter.onerror = () => {
                                this._speechSpeaking = false;
                            };
                            window.speechSynthesis.speak(utter);
                        });
                    };

                    if (window.speechSynthesis.getVoices().length > 0) {
                        speakChunks();
                    } else {
                        window.speechSynthesis.onvoiceschanged = () => {
                            window.speechSynthesis.onvoiceschanged = null;
                            if (this.previewPlaying && this.narrationEnabled && this._usingBrowserTts) {
                                speakChunks();
                            }
                        };
                        speakChunks();
                    }
                },

                stopBrowserSpeech() {
                    this._speechSpeaking = false;
                    this._speechWordPulse = 0;
                    if ('speechSynthesis' in window) {
                        try { window.speechSynthesis.cancel(); } catch (e) {}
                    }
                },

                resolvedAnimationMode() {
                    const explicit = this.activeResult?.animationMode || this.videoPrecision?.animation_mode || 'auto';
                    if (explicit && explicit !== 'auto') return explicit;
                    const p = String(this.activeResult?.prompt || this.promptText || '').toLowerCase();
                    const hasPresenterCue = /(presenter|pembaca|anchor|pemirsa|naskah|membaca|berbicara|bicara|wawancara|dialog|perempuan|wanita|pria|host|berita|bmkg|laporan|studio|avatar)/.test(p);
                    const hasFieldCue = /(banjir|gelombang|ombak|laut|dermaga|kapal|pelabuhan|hujan|angin|cuaca|pantai|teluk)/.test(p);
                    if (hasPresenterCue || this._faceRig?.detected) return 'presenter';
                    if (hasFieldCue) return 'field';
                    return 'cinematic';
                },

                activeAnimationLabel() {
                    const mode = this.resolvedAnimationMode();
                    if (mode === 'presenter') return '🎙 Presenter Lip-Sync';
                    if (mode === 'field') return '🌊 Adegan Lapangan';
                    return '🎬 Sinematik Studio';
                },

                handleCanvasClick(event) {
                    if (!this.calibratingFace) {
                        this.togglePlayback();
                        return;
                    }
                    const canvas = this.$refs.resultCanvas;
                    if (!canvas) return;
                    const rect = canvas.getBoundingClientRect();
                    const nx = Math.max(0.15, Math.min(0.85, (event.clientX - rect.left) / rect.width));
                    const ny = Math.max(0.20, Math.min(0.82, (event.clientY - rect.top) / rect.height));
                    const faceH = this._faceRig.faceH || 0.28;

                    this._faceRig = {
                        ...this._faceRig,
                        detected: true,
                        cx: nx,
                        mouthX: nx,
                        mouthY: ny,
                        mouthW: Math.max(0.065, faceH * 0.28),
                        leftEyeX: nx - faceH * 0.145,
                        rightEyeX: nx + faceH * 0.145,
                        eyeY: Math.max(0.12, ny - faceH * 0.34),
                        eyeW: Math.max(0.028, faceH * 0.125),
                    };

                    if (this._sourceImg && this._sourceImgReady) {
                        this.sampleFaceColors(this._sourceImg, this._faceRig);
                    }
                    this.calibratingFace = false;
                    this.drawVideoFrame(this.playbackTime);
                },

                analyzePresenterPhoto(img) {
                    if (!img || !img.naturalWidth || !img.naturalHeight) return;
                    try {
                        const sw = 200;
                        const sh = Math.max(100, Math.round((img.naturalHeight / img.naturalWidth) * sw));
                        const off = document.createElement('canvas');
                        off.width = sw;
                        off.height = sh;
                        const octx = off.getContext('2d', { willReadFrequently: true });
                        if (!octx) return;
                        octx.drawImage(img, 0, 0, sw, sh);
                        const data = octx.getImageData(0, 0, sw, sh).data;

                        // YCbCr skin-tone cluster detection focused strictly on upper head zone (avoids neck/chest bias)
                        const xStart = Math.floor(sw * 0.16);
                        const xEnd = Math.floor(sw * 0.84);
                        const yStart = Math.floor(sh * 0.06);
                        const yEnd = Math.floor(sh * 0.56);

                        let count = 0;
                        const xs = [];
                        const ys = [];

                        for (let y = yStart; y < yEnd; y++) {
                            for (let x = xStart; x < xEnd; x++) {
                                const idx = (y * sw + x) * 4;
                                const r = data[idx];
                                const g = data[idx + 1];
                                const b = data[idx + 2];
                                const cb = 128 - 0.168736 * r - 0.331264 * g + 0.5 * b;
                                const cr = 128 + 0.5 * r - 0.418688 * g - 0.081312 * b;
                                const lum = 0.299 * r + 0.587 * g + 0.114 * b;
                                if (lum > 55 && lum < 235 && cb >= 77 && cb <= 127 && cr >= 133 && cr <= 173 && r > g && r > b) {
                                    count++;
                                    xs.push(x);
                                    ys.push(y);
                                }
                            }
                        }

                        if (count > 75) {
                            xs.sort((a, b) => a - b);
                            ys.sort((a, b) => a - b);
                            const minX = xs[Math.floor(xs.length * 0.08)];
                            const maxX = xs[Math.floor(xs.length * 0.92)];
                            const minY = ys[Math.floor(ys.length * 0.04)];
                            const maxY = ys[Math.floor(ys.length * 0.94)];

                            const fw = (maxX - minX) / sw;
                            const fh = (maxY - minY) / sh;

                            if (fw > 0.05 && fw < 0.42 && fh > 0.10 && fh < 0.55) {
                                const headH = Math.min(fh, fw * 1.38 * (sw / sh));
                                const cx = (minX + maxX) / 2 / sw;
                                const topY = minY / sh;

                                // Refine exact mouth Y by locating highest lip-redness / crease score in lower face band
                                const cxPx = Math.round(cx * sw);
                                const lipBandHalfW = Math.max(4, Math.round(fw * sw * 0.18));
                                const lipStartY = Math.max(1, Math.round((topY + headH * 0.58) * sh));
                                const lipEndY = Math.min(sh - 2, Math.round((topY + headH * 0.84) * sh));
                                let bestLipY = Math.round((topY + headH * 0.72) * sh);
                                let bestLipScore = -1e9;
                                for (let y = lipStartY; y <= lipEndY; y++) {
                                    let rowScore = 0;
                                    for (let x = Math.max(0, cxPx - lipBandHalfW); x <= Math.min(sw - 1, cxPx + lipBandHalfW); x++) {
                                        const idx = (y * sw + x) * 4;
                                        const r = data[idx], g = data[idx + 1], b = data[idx + 2];
                                        const redness = r - (g + b) * 0.5;
                                        const lum = 0.299 * r + 0.587 * g + 0.114 * b;
                                        rowScore += redness * 1.8 - lum * 0.25;
                                    }
                                    if (rowScore > bestLipScore) {
                                        bestLipScore = rowScore;
                                        bestLipY = y;
                                    }
                                }

                                // Refine exact eye Y by locating darkest horizontal band in upper face
                                const eyeStartY = Math.max(1, Math.round((topY + headH * 0.26) * sh));
                                const eyeEndY = Math.min(sh - 2, Math.round((topY + headH * 0.48) * sh));
                                let bestEyeY = Math.round((topY + headH * 0.36) * sh);
                                let lowestLum = 1e9;
                                const eyeHalfW = Math.max(6, Math.round(fw * sw * 0.34));
                                for (let y = eyeStartY; y <= eyeEndY; y++) {
                                    let lumSum = 0;
                                    for (let x = Math.max(0, cxPx - eyeHalfW); x <= Math.min(sw - 1, cxPx + eyeHalfW); x++) {
                                        const idx = (y * sw + x) * 4;
                                        lumSum += 0.299 * data[idx] + 0.587 * data[idx + 1] + 0.114 * data[idx + 2];
                                    }
                                    if (lumSum < lowestLum) {
                                        lowestLum = lumSum;
                                        bestEyeY = y;
                                    }
                                }

                                this._faceRig = {
                                    ...this._faceRig,
                                    detected: true,
                                    cx: cx,
                                    mouthX: cx,
                                    mouthY: Math.min(0.75, bestLipY / sh),
                                    mouthW: Math.max(0.055, Math.min(0.14, fw * 0.44)),
                                    faceH: Math.max(0.16, Math.min(0.45, headH)),
                                    leftEyeX: cx - fw * 0.21,
                                    rightEyeX: cx + fw * 0.21,
                                    eyeY: Math.max(0.10, bestEyeY / sh),
                                    eyeW: Math.max(0.024, Math.min(0.06, fw * 0.20)),
                                };
                                this.sampleFaceColors(img, this._faceRig);
                                return;
                            }
                        }

                        // Fallback sensible broadcast anchor framing
                        this._faceRig.detected = false;
                        this.sampleFaceColors(img, this._faceRig);
                    } catch (e) {}
                },

                sampleFaceColors(img, rig) {
                    try {
                        const off = document.createElement('canvas');
                        off.width = 160;
                        off.height = 90;
                        const octx = off.getContext('2d', { willReadFrequently: true });
                        if (!octx) return;
                        octx.drawImage(img, 0, 0, off.width, off.height);

                        const sample = (nx, ny) => {
                            const px = Math.max(1, Math.min(off.width - 2, Math.round(nx * off.width)));
                            const py = Math.max(1, Math.min(off.height - 2, Math.round(ny * off.height)));
                            const d = octx.getImageData(px - 1, py - 1, 3, 3).data;
                            let r = 0, g = 0, b = 0;
                            for (let i = 0; i < d.length; i += 4) {
                                r += d[i]; g += d[i + 1]; b += d[i + 2];
                            }
                            const n = d.length / 4;
                            return `rgb(${Math.round(r / n)}, ${Math.round(g / n)}, ${Math.round(b / n)})`;
                        };

                        rig.lipColor = sample(rig.mouthX, rig.mouthY);
                        rig.eyelidColor = sample(rig.leftEyeX, Math.max(0.05, rig.eyeY - 0.022));
                        rig.skinColor = sample(Math.min(0.95, rig.cx + rig.mouthW * 0.7), rig.mouthY - 0.04);
                    } catch (e) {}
                },

                getVoiceEnergy(t) {
                    if (!this.previewPlaying || !this.narrationEnabled) {
                        this._smoothedVoice *= 0.75;
                        return this._smoothedVoice;
                    }

                    let raw = 0;

                    // 1) Real-time PCM voice RMS from dedicated voiceover AnalyserNode
                    if (this._voiceAnalyser && this._voiceTimeData && this._voiceAudio && !this._voiceAudio.paused && !this._voiceAudio.ended) {
                        this._voiceAnalyser.getByteTimeDomainData(this._voiceTimeData);
                        let sumSq = 0;
                        for (let i = 0; i < this._voiceTimeData.length; i++) {
                            const v = (this._voiceTimeData[i] - 128) / 128;
                            sumSq += v * v;
                        }
                        const rms = Math.sqrt(sumSq / this._voiceTimeData.length);
                        raw = Math.min(1, Math.max(0, (rms - 0.015) * 6.8));
                    } else if (this._usingBrowserTts && this._speechSpeaking) {
                        // 2) Browser TTS word-boundary syllable envelope
                        this._speechWordPulse *= 0.88;
                        const syl = Math.max(0, Math.sin(t * 15.5) * 0.5 + 0.5);
                        raw = Math.min(1, 0.25 + this._speechWordPulse * 0.55 + syl * 0.3);
                    } else if (this.audioStatus === 'Memuat Suara...' || (this._voiceAudio && !this._voiceAudio.paused && !this._voiceAudio.ended)) {
                        // Gentle syllable envelope while audio buffers
                        const cadence = Math.sin(t * 12) * Math.cos(t * 4.3);
                        raw = cadence > 0 ? Math.min(0.8, cadence * 0.9) : 0.05;
                    }

                    // Smooth attack/release for natural jaw physics
                    const alpha = raw > this._smoothedVoice ? 0.48 : 0.24;
                    this._smoothedVoice = this._smoothedVoice + (raw - this._smoothedVoice) * alpha;
                    return this._smoothedVoice;
                },

                parseDurationSeconds(durLabel) {
                    const m = String(durLabel || '10d').match(/(\d+)/);
                    const val = m ? parseInt(m[1], 10) : 10;
                    return Math.max(5, Math.min(60, val || 10));
                },

                formatTimecode(sec) {
                    const s = Math.max(0, Math.floor(Number(sec) || 0));
                    const mm = String(Math.floor(s / 60)).padStart(2, '0');
                    const ss = String(s % 60).padStart(2, '0');
                    return `${mm}:${ss}`;
                },

                downloadNarrationMp3() {
                    if (!this.activeResult) return;
                    const cleanScript = this.cleanNewsScript(this.activeResult.prompt || '');
                    if (!cleanScript) return;
                    const voice = this.currentVoice();
                    const url = this.buildTtsUrl(cleanScript, voice.id);
                    const a = document.createElement('a');
                    a.href = url;
                    const slug = String(this.activeResult.title || 'narasi')
                        .toLowerCase()
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/^-|-$/g, '')
                        .slice(0, 30);
                    a.download = `nusatv-${voice.id}-${slug || 'berita'}.mp3`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                },

                initResultVideoPlayer(session) {
                    this.stopVideoLoop();
                    this.stopAllAudio();
                    this.stopCloudPoll();
                    this.cleanupSourceVideo();
                    if (this.recordedVideoUrl && this.recordedVideoUrl.startsWith('blob:')) {
                        try { URL.revokeObjectURL(this.recordedVideoUrl); } catch (e) {}
                    }
                    this.recordedVideoUrl = null;
                    this.cloudVideoUrl = null;
                    this.cloudAiMessage = '';
                    this.cloudAiError = false;
                    this.showNativeVideo = false;
                    this.isExportingVideo = false;
                    this.exportProgress = 0;

                    const durLabel = session?.precisionPayload?.output?.duration || '10d';
                    this.playerDuration = this.parseDurationSeconds(durLabel);
                    this.playbackTime = 0;
                    this.previewPlaying = true;

                    const canvas = this.$refs.resultCanvas;
                    if (canvas) {
                        const ratio = session?.precisionPayload?.output?.aspect_ratio || '16:9';
                        if (ratio === '9:16') { canvas.width = 540; canvas.height = 960; }
                        else if (ratio === '1:1') { canvas.width = 720; canvas.height = 720; }
                        else if (ratio === '4:5') { canvas.width = 640; canvas.height = 800; }
                        else { canvas.width = 960; canvas.height = 540; }
                    }

                    // Support uploaded video clip (e.g. from Kling AI web) with native synced audio
                    const hasUploadedVideo = Boolean(session?.sourceVideoUrl);
                    if (hasUploadedVideo) {
                        const vid = document.createElement('video');
                        vid.src = session.sourceVideoUrl;
                        vid.muted = !this.narrationEnabled;
                        vid.loop = true;
                        vid.playsInline = true;
                        vid.onloadedmetadata = () => {
                            if (Number.isFinite(vid.duration) && vid.duration > 1) {
                                this.playerDuration = Math.min(120, Math.ceil(vid.duration));
                            }
                        };
                        vid.onloadeddata = () => {
                            this._sourceVideoReady = true;
                            const ctx = this.ensureAudioContext();
                            if (ctx && this._masterGain) {
                                try {
                                    const vSrc = ctx.createMediaElementSource(vid);
                                    vSrc.connect(this._masterGain);
                                } catch (e) {}
                            }
                            vid.play().catch(() => {});
                        };
                        this._sourceVideoEl = vid;
                    }

                    const img = new Image();
                    this._sourceImg = img;
                    this._sourceImgReady = false;
                    this.calibratingFace = false;
                    img.onload = () => {
                        this._sourceImgReady = true;
                        this.analyzePresenterPhoto(img);
                        this.drawVideoFrame(this.playbackTime);
                    };
                    img.onerror = () => {
                        this._sourceImgReady = false;
                        this.drawVideoFrame(this.playbackTime);
                    };
                    img.src = session?.thumb || '/images/tv/studio-hero.jpg';

                    this.startVideoLoop();
                    if (hasUploadedVideo) {
                        this.audioStatus = this.narrationEnabled ? 'Audio MP4' : 'Bisu';
                    } else if (this.narrationEnabled) {
                        this.playBroadcastChimeAndBed();
                        this.loadAndPlayVoiceover(session?.prompt || '', 0);
                    } else {
                        this.audioStatus = 'Bisu';
                    }
                },

                startVideoLoop() {
                    this.stopVideoLoop();
                    this._lastTick = performance.now();
                    const step = (now) => {
                        if (!this.activeResult) {
                            this._rafId = null;
                            return;
                        }
                        const dt = Math.min(0.1, (now - this._lastTick) / 1000);
                        this._lastTick = now;

                        if (this.previewPlaying) {
                            this.playbackTime += dt;
                            if (this.playbackTime >= this.playerDuration) {
                                if (this.isExportingVideo) {
                                    this.playbackTime = this.playerDuration;
                                } else {
                                    this.playbackTime = 0;
                                    if (this.narrationEnabled) {
                                        if (this._voiceAudio && !this._usingBrowserTts) {
                                            try {
                                                this._voiceAudio.currentTime = 0;
                                                this._voiceAudio.play().catch(() => {});
                                            } catch (e) {}
                                        }
                                    }
                                }
                            }
                        }

                        this.drawVideoFrame(this.playbackTime);
                        this._rafId = requestAnimationFrame(step);
                    };
                    this._rafId = requestAnimationFrame(step);
                },

                stopVideoLoop() {
                    if (this._rafId) {
                        cancelAnimationFrame(this._rafId);
                        this._rafId = null;
                    }
                },

                togglePlayback() {
                    if (this.showNativeVideo && this.$refs.recordedVideoEl) {
                        const vid = this.$refs.recordedVideoEl;
                        if (vid.paused) {
                            vid.play().catch(() => {});
                            this.previewPlaying = true;
                        } else {
                            vid.pause();
                            this.previewPlaying = false;
                        }
                        return;
                    }
                    this.previewPlaying = !this.previewPlaying;
                    if (this.previewPlaying) {
                        this._lastTick = performance.now();
                        if (this._sourceVideoEl) {
                            this._sourceVideoEl.muted = !this.narrationEnabled;
                            this._sourceVideoEl.play().catch(() => {});
                        }
                        if (!this._rafId) this.startVideoLoop();
                        if (this.narrationEnabled && !this._sourceVideoEl) {
                            this.ensureAudioContext();
                            if (!this._bedNodes.length) this.playBroadcastChimeAndBed();
                            if (this._voiceAudio && !this._usingBrowserTts) {
                                if (this._voiceAudio.ended) this._voiceAudio.currentTime = 0;
                                this._voiceAudio.play().catch(() => {
                                    this.loadAndPlayVoiceover(this.activeResult?.prompt || '', this.playbackTime);
                                });
                            } else {
                                this.loadAndPlayVoiceover(this.activeResult?.prompt || '', this.playbackTime);
                            }
                        }
                    } else {
                        if (this._sourceVideoEl) this._sourceVideoEl.pause();
                        this.stopNewsBed();
                        this.stopBrowserSpeech();
                        if (this._voiceAudio) {
                            try { this._voiceAudio.pause(); } catch (e) {}
                        }
                    }
                },

                restartPlayback() {
                    if (this.showNativeVideo && this.$refs.recordedVideoEl) {
                        this.$refs.recordedVideoEl.currentTime = 0;
                        this.$refs.recordedVideoEl.play().catch(() => {});
                        this.previewPlaying = true;
                        return;
                    }
                    this.playbackTime = 0;
                    this.previewPlaying = true;
                    this._lastTick = performance.now();
                    if (this._sourceVideoEl) {
                        try {
                            this._sourceVideoEl.muted = !this.narrationEnabled;
                            this._sourceVideoEl.currentTime = 0;
                            this._sourceVideoEl.play().catch(() => {});
                        } catch (e) {}
                    }
                    if (!this._rafId) this.startVideoLoop();
                    this.drawVideoFrame(0);
                    if (this.narrationEnabled && !this._sourceVideoEl) {
                        this.playBroadcastChimeAndBed();
                        if (this._voiceAudio && !this._usingBrowserTts && this._voiceAudio.readyState >= 2) {
                            try {
                                this._voiceAudio.currentTime = 0;
                                this._voiceAudio.play().catch(() => {});
                            } catch (e) {}
                        } else {
                            this.loadAndPlayVoiceover(this.activeResult?.prompt || '', 0);
                        }
                    }
                },

                seekPlayback(val) {
                    const t = Math.max(0, Math.min(this.playerDuration, parseFloat(val) || 0));
                    this.playbackTime = t;
                    this.drawVideoFrame(t);
                    if (this._voiceAudio && !this._usingBrowserTts && Number.isFinite(this._voiceAudio.duration)) {
                        try { this._voiceAudio.currentTime = Math.min(t, Math.max(0, this._voiceAudio.duration - 0.1)); } catch (e) {}
                    }
                    if (this._sourceVideoEl && Number.isFinite(this._sourceVideoEl.duration)) {
                        try { this._sourceVideoEl.currentTime = t % this._sourceVideoEl.duration; } catch (e) {}
                    }
                    if (this.showNativeVideo && this.$refs.recordedVideoEl) {
                        this.$refs.recordedVideoEl.currentTime = t;
                    }
                },

                toggleNarration() {
                    this.narrationEnabled = !this.narrationEnabled;
                    if (this._sourceVideoEl) {
                        this._sourceVideoEl.muted = !this.narrationEnabled;
                        this.ensureAudioContext();
                        this.audioStatus = this.narrationEnabled ? 'Audio MP4' : 'Bisu';
                        return;
                    }
                    if (this.narrationEnabled) {
                        this.audioStatus = 'Suara Aktif';
                        this.ensureAudioContext();
                        if (this.previewPlaying) {
                            this.playBroadcastChimeAndBed();
                            if (this._voiceAudio && !this._usingBrowserTts && this._voiceAudio.readyState >= 2) {
                                try {
                                    this._voiceAudio.currentTime = Math.min(this.playbackTime, Math.max(0, (this._voiceAudio.duration || 1) - 0.2));
                                    this._voiceAudio.play().catch(() => {});
                                } catch (e) {}
                            } else {
                                this.loadAndPlayVoiceover(this.activeResult?.prompt || '', this.playbackTime);
                            }
                        }
                    } else {
                        this.audioStatus = 'Bisu';
                        if (this._audioCtx && this._masterGain) {
                            this._masterGain.gain.setTargetAtTime(0.0, this._audioCtx.currentTime, 0.04);
                        }
                        this.stopAllAudio();
                    }
                },

                toggleFullscreen() {
                    const frame = this.$refs.playerFrame;
                    if (!frame) return;
                    if (!document.fullscreenElement) {
                        frame.requestFullscreen?.().catch(() => {});
                    } else {
                        document.exitFullscreen?.().catch(() => {});
                    }
                },

                exportVideoWebm() {
                    const canvas = this.$refs.resultCanvas;
                    if (!canvas || typeof canvas.captureStream !== 'function' || typeof MediaRecorder === 'undefined') {
                        alert('Browser ini belum mendukung perekaman video WebM secara langsung.');
                        return;
                    }
                    if (this.isExportingVideo) return;

                    this.showNativeVideo = false;
                    this.isExportingVideo = true;
                    this.exportProgress = 0;
                    this.playbackTime = 0;
                    this.previewPlaying = true;
                    this.narrationEnabled = true;
                    this.audioStatus = 'Suara Aktif';
                    this._lastTick = performance.now();
                    if (!this._rafId) this.startVideoLoop();

                    // Ensure audio starts cleanly from 00:00 so it is embedded into the WebM file
                    this.ensureAudioContext();
                    if (this._sourceVideoEl) {
                        this.audioStatus = 'Audio MP4';
                        try {
                            this._sourceVideoEl.muted = false;
                            this._sourceVideoEl.currentTime = 0;
                            this._sourceVideoEl.play().catch(() => {});
                        } catch (e) {}
                    } else {
                        this.playBroadcastChimeAndBed();
                        if (this._voiceAudio && !this._usingBrowserTts && this._voiceAudio.readyState >= 2) {
                            try {
                                this._voiceAudio.currentTime = 0;
                                this._voiceAudio.play().catch(() => {});
                            } catch (e) {}
                        } else {
                            this.loadAndPlayVoiceover(this.activeResult?.prompt || '', 0);
                        }
                    }

                    const videoStream = canvas.captureStream(30);
                    const combinedTracks = [...videoStream.getVideoTracks()];
                    if (this._audioDest && this._audioDest.stream) {
                        combinedTracks.push(...this._audioDest.stream.getAudioTracks());
                    }
                    const combinedStream = new MediaStream(combinedTracks);

                    const mimeCandidates = [
                        'video/webm;codecs=vp9,opus',
                        'video/webm;codecs=vp8,opus',
                        'video/webm;codecs=vp9',
                        'video/webm;codecs=vp8',
                        'video/webm',
                    ];
                    const mimeType = mimeCandidates.find((m) => MediaRecorder.isTypeSupported(m)) || 'video/webm';
                    const recorder = new MediaRecorder(combinedStream, {
                        mimeType,
                        videoBitsPerSecond: 3500000,
                        audioBitsPerSecond: 128000,
                    });
                    const chunks = [];

                    recorder.ondataavailable = (ev) => {
                        if (ev.data && ev.data.size > 0) chunks.push(ev.data);
                    };

                    recorder.onstop = () => {
                        const blob = new Blob(chunks, { type: mimeType });
                        if (this.recordedVideoUrl) {
                            try { URL.revokeObjectURL(this.recordedVideoUrl); } catch (e) {}
                        }
                        this.recordedVideoUrl = URL.createObjectURL(blob);
                        this.isExportingVideo = false;
                        this.exportProgress = 100;
                        this.stopAllAudio();
                        this.showNativeVideo = true;

                        const slug = String(this.activeResult?.title || 'produksi')
                            .toLowerCase()
                            .replace(/[^a-z0-9]+/g, '-')
                            .replace(/^-|-$/g, '')
                            .slice(0, 40);
                        const a = document.createElement('a');
                        a.href = this.recordedVideoUrl;
                        a.download = `nusatv-ruang-produksi-${slug || 'video'}.webm`;
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);

                        this.$nextTick(() => {
                            if (this.$refs.recordedVideoEl) {
                                this.$refs.recordedVideoEl.muted = false;
                                this.$refs.recordedVideoEl.currentTime = 0;
                                this.$refs.recordedVideoEl.play().catch(() => {});
                            }
                        });
                    };

                    recorder.start(250);
                    const totalMs = this.playerDuration * 1000;
                    const startedAt = performance.now();
                    const timer = setInterval(() => {
                        const elapsed = performance.now() - startedAt;
                        this.exportProgress = Math.min(99, Math.round((elapsed / totalMs) * 100));
                        if (elapsed >= totalMs || !this.activeResult) {
                            clearInterval(timer);
                            if (recorder.state !== 'inactive') {
                                recorder.stop();
                            }
                            videoStream.getTracks().forEach((tr) => tr.stop());
                        }
                    }, 120);
                },

                cleanNewsScript(raw) {
                    return String(raw || '')
                        .replace(/^\/[^\s]+\s*/, '')
                        .replace(/^(tolong\s+)?(buatkan|buat|bikinkan|bikin)\s+(vidio|video|klip|berita)\s*[:\-]?\s*/i, '')
                        .replace(/^[\s"'“”‘’]+|[\s"'“”‘’]+$/g, '')
                        .replace(/\s+/g, ' ')
                        .trim();
                },

                splitScriptChunks(text) {
                    const clean = this.cleanNewsScript(text);
                    if (!clean) return ['Ruang Produksi NusaTV Detik Ambon'];
                    const words = clean.split(/\s+/);
                    const chunks = [];
                    const perChunk = 13;
                    for (let i = 0; i < words.length; i += perChunk) {
                        chunks.push(words.slice(i, i + perChunk).join(' '));
                    }
                    return chunks.length ? chunks : [clean];
                },

                wrapCanvasLines(ctx, text, maxWidth) {
                    const words = String(text || '').split(/\s+/);
                    const lines = [];
                    let line = '';
                    for (const w of words) {
                        const test = line ? line + ' ' + w : w;
                        if (ctx.measureText(test).width > maxWidth && line) {
                            lines.push(line);
                            line = w;
                        } else {
                            line = test;
                        }
                    }
                    if (line) lines.push(line);
                    return lines.slice(0, 2);
                },

                drawTalkingPresenterOnFrame(fctx, W, H, t, voiceLevel) {
                    const rig = this._faceRig;
                    if (!rig || !this._frameCanvas) return;

                    const mx = rig.mouthX * W;
                    const my = rig.mouthY * H;
                    const mw = Math.max(24, rig.mouthW * W);
                    const fh = Math.max(85, rig.faceH * H);

                    // 1) Audio-driven realistic jaw & lower-lip vertical strip warp
                    const mouthOpen = Math.min(1, Math.max(0, voiceLevel * 1.45));
                    const jawDrop = mouthOpen * Math.min(16, fh * 0.085);

                    if (jawDrop > 0.6) {
                        // Snapshot current clean face region before warping
                        const regionW = Math.round(mw * 2.5);
                        const regionH = Math.round(fh * 0.42);
                        const rx = Math.max(0, Math.round(mx - regionW / 2));
                        const ry = Math.max(0, Math.round(my - 2));
                        const rw = Math.min(W - rx, regionW);
                        const rh = Math.min(H - ry, regionH);

                        if (rw > 12 && rh > 12) {
                            const chinSnap = document.createElement('canvas');
                            chinSnap.width = rw;
                            chinSnap.height = rh;
                            const sctx = chinSnap.getContext('2d');
                            sctx.drawImage(this._frameCanvas, rx, ry, rw, rh, 0, 0, rw, rh);

                            // Draw feathered dark inner mouth cavity first
                            const openH = Math.max(2, jawDrop * 0.92);
                            const openW = mw * (0.42 + mouthOpen * 0.14);

                            fctx.save();
                            const cavGrad = fctx.createRadialGradient(mx, my + openH * 0.45, 1, mx, my + openH * 0.45, Math.max(openW, openH));
                            cavGrad.addColorStop(0, 'rgba(38, 12, 16, 0.92)');
                            cavGrad.addColorStop(0.68, 'rgba(64, 22, 28, 0.85)');
                            cavGrad.addColorStop(1, 'rgba(92, 34, 42, 0.15)');
                            fctx.fillStyle = cavGrad;
                            fctx.beginPath();
                            fctx.ellipse(mx, my + openH * 0.48, openW, openH * 0.62, 0, 0, Math.PI * 2);
                            fctx.fill();

                            // Subtle natural upper teeth highlight when vowels open wider
                            if (mouthOpen > 0.25) {
                                fctx.fillStyle = `rgba(248, 241, 236, ${Math.min(0.68, mouthOpen * 0.72).toFixed(2)})`;
                                fctx.beginPath();
                                fctx.ellipse(mx, my + openH * 0.20, openW * 0.64, Math.max(1.5, openH * 0.20), 0, 0, Math.PI);
                                fctx.fill();
                            }

                            // Warp real lower lip + chin downward in smooth tapered horizontal strips
                            const stripCount = 16;
                            for (let i = 0; i < stripCount; i++) {
                                const frac = i / stripCount;
                                // Peak drop at lower lip, tapering smoothly to 0 near neck/collar
                                const taper = Math.pow(1 - frac, 1.45);
                                const sy = Math.floor(frac * rh);
                                const sh = Math.max(1, Math.ceil(rh / stripCount) + 1);
                                const dy = ry + sy + jawDrop * taper;
                                // Horizontal elliptical mask taper so edges blend seamlessly into cheeks
                                const sideInset = Math.round((1 - Math.sin(Math.min(1, frac * 1.4) * Math.PI * 0.5)) * rw * 0.12);
                                const sw = Math.max(4, rw - sideInset * 2);
                                fctx.drawImage(chinSnap, sideInset, sy, sw, sh, rx + sideInset, dy, sw, sh);
                            }

                            // Soft sampled-color lower-lip rim blend
                            fctx.strokeStyle = rig.lipColor || 'rgb(188, 92, 96)';
                            fctx.globalAlpha = 0.42;
                            fctx.lineWidth = Math.max(1.5, openH * 0.22);
                            fctx.beginPath();
                            fctx.ellipse(mx, my + openH * 0.52, openW * 0.92, openH * 0.58, 0, 0.15, Math.PI - 0.15);
                            fctx.stroke();
                            fctx.restore();
                        }
                    }

                    // 2) Natural periodic eye blinking (every ~3.8s, 170ms blink curve)
                    const blinkCycle = t % 3.85;
                    let blinkAmount = 0;
                    if (blinkCycle > 3.55 && blinkCycle < 3.74) {
                        const bp = (blinkCycle - 3.55) / 0.19;
                        blinkAmount = Math.sin(bp * Math.PI);
                    }
                    if (blinkAmount > 0.08) {
                        const eyes = [
                            { x: rig.leftEyeX * W, y: rig.eyeY * H },
                            { x: rig.rightEyeX * W, y: rig.eyeY * H },
                        ];
                        const ew = Math.max(10, rig.eyeW * W);
                        const eh = Math.max(4, ew * 0.36 * blinkAmount);

                        fctx.save();
                        eyes.forEach((eye) => {
                            fctx.fillStyle = rig.eyelidColor || 'rgb(198, 150, 126)';
                            fctx.globalAlpha = Math.min(0.95, blinkAmount * 1.05);
                            fctx.beginPath();
                            fctx.ellipse(eye.x, eye.y, ew * 0.56, eh, 0, 0, Math.PI * 2);
                            fctx.fill();

                            // Subtle lash crease
                            fctx.strokeStyle = 'rgba(28, 18, 16, 0.65)';
                            fctx.lineWidth = 1.4;
                            fctx.beginPath();
                            fctx.moveTo(eye.x - ew * 0.48, eye.y + eh * 0.18);
                            fctx.quadraticCurveTo(eye.x, eye.y + eh * 0.55, eye.x + ew * 0.48, eye.y + eh * 0.18);
                            fctx.stroke();
                        });
                        fctx.restore();
                    }
                },

                drawFieldAtmosphere(ctx, W, H, t, promptLower) {
                    const hasRain = /(hujan|banjir|badai|gelombang|cuaca|bmkg)/.test(promptLower);
                    const hasWater = /(laut|gelombang|ombak|dermaga|kapal|pelabuhan|teluk|pantai|banjir)/.test(promptLower);

                    if (hasWater) {
                        // Subtle animated water shimmer in lower frame
                        ctx.save();
                        for (let i = 0; i < 14; i++) {
                            const wy = H * (0.64 + (i % 7) * 0.045);
                            const wx = ((t * (38 + (i % 4) * 14) + i * 97) % (W + 160)) - 80;
                            const ww = 48 + (i % 3) * 28;
                            ctx.strokeStyle = 'rgba(186, 230, 253, 0.22)';
                            ctx.lineWidth = 1.5;
                            ctx.beginPath();
                            ctx.moveTo(wx, wy);
                            ctx.quadraticCurveTo(wx + ww * 0.5, wy + Math.sin(t * 4 + i) * 3, wx + ww, wy);
                            ctx.stroke();
                        }
                        ctx.restore();
                    }

                    if (hasRain) {
                        // Subtle documentary rain/wind mist streaks
                        ctx.save();
                        ctx.strokeStyle = 'rgba(224, 242, 254, 0.20)';
                        ctx.lineWidth = 1;
                        for (let r = 0; r < 34; r++) {
                            const rx = ((r * 73 + t * 210) % (W + 100)) - 50;
                            const ry = ((r * 59 + t * 520) % (H + 80)) - 40;
                            ctx.beginPath();
                            ctx.moveTo(rx, ry);
                            ctx.lineTo(rx - 8, ry + 22);
                            ctx.stroke();
                        }
                        ctx.restore();
                    }
                },

                drawCinematicBokeh(ctx, W, H, t) {
                    ctx.save();
                    for (let i = 0; i < 10; i++) {
                        const bx = ((i * 113 + t * (14 + i * 2)) % (W + 80)) - 40;
                        const by = H * 0.18 + Math.sin(t * 0.8 + i * 1.3) * (H * 0.25) + (i % 3) * 60;
                        const rad = 18 + (i % 4) * 12;
                        const g = ctx.createRadialGradient(bx, by, 1, bx, by, rad);
                        g.addColorStop(0, i % 2 === 0 ? 'rgba(250, 204, 21, 0.14)' : 'rgba(56, 189, 248, 0.14)');
                        g.addColorStop(1, 'rgba(255, 255, 255, 0)');
                        ctx.fillStyle = g;
                        ctx.beginPath();
                        ctx.arc(bx, by, rad, 0, Math.PI * 2);
                        ctx.fill();
                    }
                    ctx.restore();
                },

                drawVideoFrame(t) {
                    const canvas = this.$refs.resultCanvas;
                    if (!canvas || !this.activeResult) return;
                    const ctx = canvas.getContext('2d');
                    if (!ctx) return;

                    const W = canvas.width;
                    const H = canvas.height;
                    const dur = Math.max(1, this.playerDuration || 10);
                    const progress = Math.min(1, Math.max(0, t / dur));

                    const payload = this.activeResult.precisionPayload;
                    const movement = payload?.precision?.camera_movement || 'Handheld Liputan';
                    const intensity = Number(payload?.precision?.motion_intensity ?? 5);
                    const factor = intensity / 5;
                    const showLowerThird = payload ? Boolean(payload.output?.lower_third_overlay) : true;
                    const subjectLock = Boolean(payload?.precision?.subject_lock);
                    const focalRegion = payload?.precision?.focal_region || 'Subjek Utama';
                    const animMode = this.resolvedAnimationMode();
                    const voiceLevel = this.getVoiceEnergy(t);
                    const promptLower = String(this.activeResult.prompt || '').toLowerCase();

                    // Clear background
                    ctx.fillStyle = '#071124';
                    ctx.fillRect(0, 0, W, H);

                    // Compute smooth, clearly visible broadcast camera motion transform
                    const introEase = Math.min(1, t / 0.85);
                    const introScaleBoost = (1 - introEase) * (1 - introEase) * 0.10;
                    const speechNodY = animMode === 'presenter' ? (voiceLevel * 3.2 * Math.sin(t * 7.5)) : 0;
                    const speechTilt = animMode === 'presenter' ? (voiceLevel * 0.005 * Math.sin(t * 3.8)) : 0;
                    const breatheScale = animMode === 'presenter' ? (Math.sin(t * 1.9) * 0.006) : 0;

                    let scale = 1.06 + introScaleBoost + breatheScale;
                    let tx = 0;
                    let ty = speechNodY;
                    let rot = speechTilt;

                    if (movement === 'Handheld Liputan') {
                        const camAmp = animMode === 'presenter' ? 0.45 : 1.0;
                        scale = 1.04 + progress * 0.06 * factor + 0.012 * Math.sin(t * 1.5) * factor * camAmp + introScaleBoost + breatheScale;
                        tx = (Math.sin(t * 1.45) * 12 + Math.cos(t * 0.7) * 5) * factor * camAmp;
                        ty = Math.cos(t * 1.2) * 6 * factor * camAmp + speechNodY;
                        rot = Math.sin(t * 0.95) * 0.006 * factor * camAmp + speechTilt;
                    } else if (movement === 'Slow Pan Kiri-Kanan') {
                        scale = 1.16 + introScaleBoost;
                        tx = (-0.5 + progress) * W * 0.12 * factor;
                    } else if (movement === 'Dolly Zoom Halus') {
                        scale = 1.03 + progress * 0.16 * factor + introScaleBoost;
                    } else if (movement === 'Aerial Tracking') {
                        scale = 1.13 + progress * 0.08 * factor + introScaleBoost;
                        tx = (-0.5 + progress) * W * 0.08 * factor;
                        ty = (0.5 - progress) * H * 0.05 * factor;
                    } else if (movement === 'Orbit Subjek') {
                        scale = 1.12 + introScaleBoost;
                        tx = Math.sin(progress * Math.PI * 2) * 20 * factor;
                        ty = Math.cos(progress * Math.PI * 2) * 9 * factor + speechNodY;
                        rot = Math.sin(progress * Math.PI * 2) * 0.009 * factor + speechTilt;
                    } else {
                        scale = 1.02 + progress * 0.03 + introScaleBoost + breatheScale;
                    }

                    // Prepare offscreen frame canvas so presenter lip-sync & blinks transform cleanly with camera
                    if (!this._frameCanvas || this._frameCanvas.width !== W || this._frameCanvas.height !== H) {
                        this._frameCanvas = document.createElement('canvas');
                        this._frameCanvas.width = W;
                        this._frameCanvas.height = H;
                    }
                    const fctx = this._frameCanvas.getContext('2d');
                    fctx.fillStyle = '#071124';
                    fctx.fillRect(0, 0, W, H);

                    if (this._sourceVideoEl && this._sourceVideoReady && this._sourceVideoEl.videoWidth > 0) {
                        const vw = this._sourceVideoEl.videoWidth;
                        const vh = this._sourceVideoEl.videoHeight;
                        const coverScale = Math.max(W / vw, H / vh);
                        const dw = vw * coverScale;
                        const dh = vh * coverScale;
                        fctx.drawImage(this._sourceVideoEl, (W - dw) / 2, (H - dh) / 2, dw, dh);
                    } else if (this._sourceImg && this._sourceImgReady && this._sourceImg.naturalWidth > 0) {
                        const iw = this._sourceImg.naturalWidth;
                        const ih = this._sourceImg.naturalHeight;
                        const coverScale = Math.max(W / iw, H / ih);
                        const dw = iw * coverScale;
                        const dh = ih * coverScale;
                        fctx.drawImage(this._sourceImg, (W - dw) / 2, (H - dh) / 2, dw, dh);

                        // Apply realistic Talking Presenter (Lip-Sync + Jaw Warp + Eye Blink) directly on photo frame
                        if (animMode === 'presenter') {
                            this.drawTalkingPresenterOnFrame(fctx, W, H, t, voiceLevel);
                        }
                    } else {
                        const bgGrad = fctx.createLinearGradient(0, 0, W, H);
                        bgGrad.addColorStop(0, '#0f2f7d');
                        bgGrad.addColorStop(0.55, '#0b2156');
                        bgGrad.addColorStop(1, '#6e1222');
                        fctx.fillStyle = bgGrad;
                        fctx.fillRect(0, 0, W, H);
                    }

                    // Draw animated frame canvas onto main broadcast canvas with camera motion
                    ctx.save();
                    ctx.translate(W / 2 + tx, H / 2 + ty);
                    ctx.rotate(rot);
                    ctx.scale(scale, scale);
                    ctx.drawImage(this._frameCanvas, -W / 2, -H / 2, W, H);
                    ctx.restore();

                    // Prompt-driven atmospheric / cinematic scene effects
                    if (animMode === 'field') {
                        this.drawFieldAtmosphere(ctx, W, H, t, promptLower);
                    } else if (animMode === 'cinematic') {
                        this.drawCinematicBokeh(ctx, W, H, t);
                    }

                    // If user is calibrating mouth position, show live reticle on detected mouth
                    if (this.calibratingFace && animMode === 'presenter') {
                        const rx = this._faceRig.mouthX * W;
                        const ry = this._faceRig.mouthY * H;
                        ctx.save();
                        ctx.strokeStyle = '#facc15';
                        ctx.lineWidth = 2;
                        ctx.beginPath();
                        ctx.arc(rx, ry, 18, 0, Math.PI * 2);
                        ctx.stroke();
                        ctx.beginPath();
                        ctx.moveTo(rx - 24, ry); ctx.lineTo(rx + 24, ry);
                        ctx.moveTo(rx, ry - 24); ctx.lineTo(rx, ry + 24);
                        ctx.stroke();
                        ctx.restore();
                    }

                    // Subtle moving studio broadcast light gleam
                    const gleamX = ((t * 0.22) % 1.4 - 0.2) * W;
                    const gleamGrad = ctx.createLinearGradient(gleamX - 140, 0, gleamX + 140, H);
                    gleamGrad.addColorStop(0, 'rgba(255, 255, 255, 0)');
                    gleamGrad.addColorStop(0.5, 'rgba(147, 197, 253, 0.07)');
                    gleamGrad.addColorStop(1, 'rgba(255, 255, 255, 0)');
                    ctx.fillStyle = gleamGrad;
                    ctx.fillRect(0, 0, W, H);

                    // Crisp 0.55s opening broadcast reveal wipe
                    if (t < 0.55) {
                        const wipePct = 1 - (t / 0.55);
                        ctx.fillStyle = `rgba(11, 33, 86, ${(wipePct * 0.72).toFixed(2)})`;
                        ctx.fillRect(0, 0, W * wipePct, H);
                        ctx.fillStyle = '#e11d48';
                        ctx.fillRect(W * wipePct - 4, 0, 5, H);
                    }

                    // Top & bottom cinematic broadcast scrims
                    const topGrad = ctx.createLinearGradient(0, 0, 0, H * 0.24);
                    topGrad.addColorStop(0, 'rgba(4, 9, 20, 0.78)');
                    topGrad.addColorStop(1, 'rgba(4, 9, 20, 0)');
                    ctx.fillStyle = topGrad;
                    ctx.fillRect(0, 0, W, H * 0.24);

                    const botGrad = ctx.createLinearGradient(0, H * 0.56, 0, H);
                    botGrad.addColorStop(0, 'rgba(4, 9, 20, 0)');
                    botGrad.addColorStop(0.55, 'rgba(7, 22, 59, 0.72)');
                    botGrad.addColorStop(1, 'rgba(7, 22, 59, 0.95)');
                    ctx.fillStyle = botGrad;
                    ctx.fillRect(0, H * 0.56, W, H * 0.44);

                    // Top-left ON AIR / Studio badge
                    const pad = Math.round(W * 0.025);
                    ctx.save();
                    ctx.fillStyle = '#e11d48';
                    ctx.beginPath();
                    ctx.roundRect?.(pad, pad, 108, 28, 6);
                    if (!ctx.roundRect) ctx.rect(pad, pad, 108, 28);
                    ctx.fill();

                    // Pulsing white dot
                    const pulseAlpha = 0.45 + 0.55 * Math.abs(Math.sin(t * 3.5));
                    ctx.fillStyle = `rgba(255,255,255,${pulseAlpha.toFixed(2)})`;
                    ctx.beginPath();
                    ctx.arc(pad + 15, pad + 14, 4.5, 0, Math.PI * 2);
                    ctx.fill();

                    ctx.fillStyle = '#ffffff';
                    ctx.font = '800 12px "Plus Jakarta Sans", sans-serif';
                    ctx.textBaseline = 'middle';
                    ctx.fillText('VIDEO AI', pad + 27, pad + 14.5);

                    // Studio tag pill
                    const studioLabel = 'RUANG PRODUKSI NUSATV DETIK AMBON';
                    ctx.font = '700 11px "Plus Jakarta Sans", sans-serif';
                    const studioW = ctx.measureText(studioLabel).width + 20;
                    ctx.fillStyle = 'rgba(9, 24, 62, 0.84)';
                    ctx.beginPath();
                    ctx.roundRect?.(pad + 116, pad, studioW, 28, 6);
                    if (!ctx.roundRect) ctx.rect(pad + 116, pad, studioW, 28);
                    ctx.fill();
                    ctx.fillStyle = '#fde047';
                    ctx.fillText(studioLabel, pad + 126, pad + 14.5);

                    // Top-right timecode + live audio spectrum bars pill
                    const tcText = `${this.formatTimecode(t)} / ${this.formatTimecode(dur)}`;
                    ctx.font = '700 12px "JetBrains Mono", monospace';
                    const eqWidth = this.narrationEnabled ? 36 : 0;
                    const tcW = ctx.measureText(tcText).width + 20 + eqWidth;
                    const tcX = W - pad - tcW;
                    ctx.fillStyle = 'rgba(0, 0, 0, 0.72)';
                    ctx.beginPath();
                    ctx.roundRect?.(tcX, pad, tcW, 28, 6);
                    if (!ctx.roundRect) ctx.rect(tcX, pad, tcW, 28);
                    ctx.fill();

                    if (this.narrationEnabled) {
                        if (this._analyser && this._freqData) {
                            this._analyser.getByteFrequencyData(this._freqData);
                        }
                        for (let b = 0; b < 5; b++) {
                            let level = 0.2;
                            if (this.previewPlaying) {
                                const bin = this._freqData ? (this._freqData[b + 1] || 0) / 255 : 0;
                                level = Math.max(bin, 0.25 + 0.55 * Math.abs(Math.sin(t * (7 + b * 2.1) + b)));
                            }
                            const barH = Math.max(4, Math.round(level * 15));
                            ctx.fillStyle = b % 2 === 0 ? '#38bdf8' : '#facc15';
                            ctx.fillRect(tcX + 8 + b * 5.5, pad + 21 - barH, 3.5, barH);
                        }
                    }

                    ctx.fillStyle = '#e2e8f0';
                    ctx.fillText(tcText, tcX + 10 + eqWidth, pad + 14.5);
                    ctx.restore();

                    // Subject Lock reticle (Video AI precision mode)
                    if (subjectLock) {
                        const rw = Math.round(W * 0.22);
                        const rh = Math.round(H * 0.24);
                        const rx = Math.round((W - rw) / 2);
                        const ry = Math.round((H - rh) / 2 - H * 0.04);
                        ctx.save();
                        ctx.strokeStyle = 'rgba(251, 191, 36, 0.72)';
                        ctx.lineWidth = 2;
                        ctx.strokeRect(rx, ry, rw, rh);
                        ctx.fillStyle = 'rgba(0, 0, 0, 0.75)';
                        ctx.fillRect(rx, ry - 20, 140, 18);
                        ctx.fillStyle = '#fde047';
                        ctx.font = '700 10px "JetBrains Mono", monospace';
                        ctx.textBaseline = 'middle';
                        ctx.fillText('◎ ' + focalRegion, rx + 6, ry - 11);
                        ctx.restore();
                    }

                    // Dynamic Synced Broadcast Subtitle (from prompt/news script)
                    const chunks = this.splitScriptChunks(this.activeResult.prompt);
                    const chunkIdx = Math.min(chunks.length - 1, Math.floor(progress * chunks.length));
                    const activeSubtitle = chunks[chunkIdx] || '';

                    const lowerH = showLowerThird ? 74 : 0;
                    const subBottomY = H - pad - lowerH - 12;

                    if (activeSubtitle) {
                        ctx.save();
                        ctx.font = '600 15px "Plus Jakarta Sans", sans-serif';
                        const lines = this.wrapCanvasLines(ctx, activeSubtitle, W - pad * 4);
                        const lineH = 22;
                        const boxH = lines.length * lineH + 16;
                        const boxY = subBottomY - boxH;
                        ctx.fillStyle = 'rgba(4, 9, 20, 0.78)';
                        ctx.beginPath();
                        ctx.roundRect?.(pad, boxY, W - pad * 2, boxH, 8);
                        if (!ctx.roundRect) ctx.rect(pad, boxY, W - pad * 2, boxH);
                        ctx.fill();
                        ctx.fillStyle = '#ffffff';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        lines.forEach((ln, idx) => {
                            ctx.fillText(ln, W / 2, boxY + 14 + idx * lineH + 4);
                        });
                        ctx.restore();
                    }

                    // Broadcast Lower-Third Banner
                    if (showLowerThird) {
                        const ly = H - pad - 66;
                        const lw = W - pad * 2;
                        ctx.save();
                        ctx.fillStyle = 'rgba(11, 33, 86, 0.92)';
                        ctx.beginPath();
                        ctx.roundRect?.(pad, ly, lw, 60, 8);
                        if (!ctx.roundRect) ctx.rect(pad, ly, lw, 60);
                        ctx.fill();

                        // Crimson vertical bar
                        ctx.fillStyle = '#e11d48';
                        ctx.fillRect(pad, ly, 6, 60);

                        const headerMeta = payload
                            ? `RUANG PRODUKSI NUSATV DETIK AMBON • ${payload.source_photo.title}`
                            : `RUANG PRODUKSI NUSATV DETIK AMBON • ${this.activeResult.tab}`;
                        const mainLine = payload
                            ? payload.newsroom_notes
                            : this.activeResult.title;

                        ctx.fillStyle = '#facc15';
                        ctx.font = '800 11px "Plus Jakarta Sans", sans-serif';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(headerMeta.toUpperCase(), pad + 18, ly + 19);

                        ctx.fillStyle = '#ffffff';
                        ctx.font = '700 15px "Plus Jakarta Sans", sans-serif';
                        const trimmedMain = mainLine.length > 76 ? mainLine.slice(0, 75) + '…' : mainLine;
                        ctx.fillText(trimmedMain, pad + 18, ly + 42);
                        ctx.restore();
                    }

                    // Bottom progress hairline
                    ctx.fillStyle = 'rgba(255, 255, 255, 0.2)';
                    ctx.fillRect(0, H - 4, W, 4);
                    ctx.fillStyle = '#e11d48';
                    ctx.fillRect(0, H - 4, W * progress, 4);
                },

                generateProduction() {
                    const isVideoAi = this.activeComposerTab === 'Video AI';
                    const text = this.promptText.trim() || (isVideoAi ? 'Animasikan foto sumber secara natural dengan akurasi jurnalistik tinggi.' : '');
                    if (!text) return;
                    if (isVideoAi && !this.promptText.trim()) {
                        this.promptText = text;
                    }

                    const precisionPayload = isVideoAi ? this.buildVideoPrecisionPayload() : null;
                    const cleanedDisplay = this.cleanNewsScript(text);
                    const cleanTitle = isVideoAi
                        ? (precisionPayload.source_photo.title + ' — ' + precisionPayload.precision.camera_movement)
                        : (cleanedDisplay.slice(0, 52) || ('Produksi ' + this.activeComposerTab));

                    const newSession = {
                        id: 'sesi-' + Date.now(),
                        title: cleanTitle,
                        tab: this.activeComposerTab,
                        engine: this.selectedEngine,
                        thumb: isVideoAi ? this.currentSourcePhotoImage() : (this.referencePreview || '/images/tv/studio-hero.jpg'),
                        sourceVideoUrl: this.referenceVideoUrl || null,
                        animationMode: this.videoPrecision.animation_mode || 'auto',
                        voiceId: this.selectedVoiceId,
                        prompt: text,
                        precisionPayload: precisionPayload,
                        storyboard: isVideoAi
                            ? [
                                {
                                    scene: 'Tahap 01 • Kunci Subjek',
                                    heading: precisionPayload.precision.focal_region + (precisionPayload.precision.subject_lock ? ' (Terkunci)' : ''),
                                    detail: 'Sumber: ' + precisionPayload.source_photo.title + ' (' + precisionPayload.source_photo.id + ') dengan konsistensi ' + precisionPayload.precision.consistency_lock_pct + '%.',
                                },
                                {
                                    scene: 'Tahap 02 • Kamera & Gerak',
                                    heading: precisionPayload.precision.camera_movement + ' • Intensitas ' + precisionPayload.precision.motion_intensity + '/10',
                                    detail: 'Kontinuitas frame ' + precisionPayload.precision.frame_continuity_pct + '% menggunakan mesin ' + precisionPayload.engine + '.',
                                },
                                {
                                    scene: 'Tahap 03 • Output Siaran',
                                    heading: precisionPayload.output.aspect_ratio + ' • Durasi ' + precisionPayload.output.duration,
                                    detail: (precisionPayload.output.lower_third_overlay ? 'Lower-third redaksi aktif: ' : 'Tanpa lower-third: ') + precisionPayload.newsroom_notes,
                                },
                            ]
                            : [
                                {
                                    scene: 'Tahap 01 • Konsep',
                                    heading: 'Brief ' + this.activeComposerTab,
                                    detail: 'Konsep disusun di Ruang Produksi NusaTV Detik Ambon dengan mode ' + (this.autoMode ? 'Auto' : 'Manual') + '.',
                                },
                                {
                                    scene: 'Tahap 02 • Produksi',
                                    heading: 'Struktur Visual & Audio',
                                    detail: 'Penyesuaian rasio siaran 16:9 HD, grafis lower-third, dan ritme penyuntingan untuk tayangan digital.',
                                },
                                {
                                    scene: 'Tahap 03 • Siap Tayang',
                                    heading: 'Ekspor ke Playout / VOD',
                                    detail: 'Siap dipublikasikan ke kanal siaran 24 jam WIT atau arsip video Ruang Produksi NusaTV Detik Ambon.',
                                },
                            ],
                    };

                    // Deduplicate identical prompt+tab sessions so sidebar stays neat and uncluttered
                    const normPrompt = text.toLowerCase();
                    const remaining = this.sessions.filter(
                        (s) => !((s.tab || '') === this.activeComposerTab && String(s.prompt || '').trim().toLowerCase() === normPrompt)
                    );
                    this.sessions = [newSession, ...remaining.slice(0, 14)];
                    this.activeSessionId = newSession.id;
                    this.activeResult = newSession;
                    this.$nextTick(() => this.initResultVideoPlayer(newSession));
                    this.persistSessions();
                },

                saveToCanvas() {
                    if (!this.activeResult) return;
                    const exists = this.canvasItems.some((c) => c.id === this.activeResult.id);
                    if (!exists) {
                        this.canvasItems.unshift({
                            id: this.activeResult.id,
                            title: this.activeResult.title,
                        });
                        this.persistCanvas();
                    }
                },

                nextSlide() {
                    this.slideIndex = (this.slideIndex + 1) % this.featuredSlides.length;
                },

                prevSlide() {
                    this.slideIndex = (this.slideIndex - 1 + this.featuredSlides.length) % this.featuredSlides.length;
                },
            };
        };
    </script>

    <style>
        /* Self-contained Ruang Produksi layout & dark theme (immune to stale hosting CSS cache) */
        .nusa-pr-shell {
            background-color: #0b0d12 !important;
            color: #f1f5f9;
            border-radius: 1.5rem;
            border: 1px solid rgba(147, 197, 253, 0.22);
            overflow: hidden;
        }
        .nusa-pr-topbar {
            background-color: #10131a !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
        }
        .nusa-pr-layout {
            display: flex;
            flex-direction: column;
            width: 100%;
        }
        .nusa-pr-sidebar {
            display: none;
            background-color: #111319 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 0.75rem;
        }
        .nusa-pr-sidebar.nusa-pr-sidebar-open {
            display: block;
        }
        .nusa-pr-main {
            flex: 1 1 0%;
            min-width: 0;
            width: 100%;
            background: radial-gradient(circle at top, rgba(37, 99, 235, 0.16), transparent 45%), #0b0d12 !important;
            padding: 1.25rem;
        }
        .nusa-pr-center {
            max-width: 56rem;
            margin-left: auto;
            margin-right: auto;
            text-align: center;
        }
        .nusa-pr-modebar {
            background-color: #151922 !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            border-radius: 9999px;
            padding: 0.25rem;
        }
        .nusa-pr-composer {
            max-width: 56rem;
            margin-left: auto;
            margin-right: auto;
            background-color: #151820 !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
        }
        .nusa-pr-result-split {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
        }
        .nusa-pr-featured-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
        }
        .nusa-pr-studio-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.75rem;
        }
        .nusa-pr-voice-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.5rem;
        }
        .nusa-pr-studio-card {
            background-color: #151820 !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem;
            text-align: left;
        }
        .nusa-pr-tpl-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }
        .nusa-pr-tpl-card {
            background-color: #151820 !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            position: relative;
            overflow: hidden;
        }
        .nusa-pr-tpl-card > div:first-child {
            aspect-ratio: 4 / 5;
            width: 100%;
        }
        .nusa-pr-shell [class*="bg-[#0e1117]"] { background-color: #0e1117 !important; }
        .nusa-pr-shell [class*="bg-[#151820]"] { background-color: #151820 !important; }
        .nusa-pr-shell [class*="bg-[#121826]"] { background-color: #121826 !important; }
        .nusa-pr-shell [class*="bg-[#0c1018]"] { background-color: #0c1018 !important; }
        .nusa-pr-shell [class*="bg-[#090c12]"] { background-color: #090c12 !important; }
        .nusa-pr-shell [class*="bg-[#12101f]"] { background-color: #12101f !important; }
        .nusa-pr-shell [class*="text-[#0b0d12]"] { color: #0b0d12 !important; }
        @media (min-width: 640px) {
            .nusa-pr-main { padding: 1.5rem; }
            .nusa-pr-studio-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .nusa-pr-voice-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .nusa-pr-tpl-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (min-width: 768px) {
            .nusa-pr-studio-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (min-width: 1024px) {
            .nusa-pr-layout {
                display: grid;
                grid-template-columns: 224px minmax(0, 1fr);
                align-items: stretch;
            }
            .nusa-pr-sidebar {
                display: block !important;
                border-bottom: 0;
                border-right: 1px solid rgba(255, 255, 255, 0.1);
            }
            .nusa-pr-result-split {
                grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
            }
            .nusa-pr-tpl-grid {
                grid-template-columns: repeat(6, minmax(0, 1fr));
            }
        }
        @media (min-width: 1280px) {
            .nusa-pr-featured-row {
                grid-template-columns: minmax(0, 4fr) minmax(0, 8fr);
            }
        }

        @keyframes nusaHandheld {
            0%   { transform: scale(1.06) translate(0px, 0px) rotate(0deg); }
            25%  { transform: scale(1.075) translate(3px, -2px) rotate(0.35deg); }
            50%  { transform: scale(1.07) translate(-2px, 2px) rotate(-0.3deg); }
            75%  { transform: scale(1.08) translate(2px, 1px) rotate(0.2deg); }
            100% { transform: scale(1.06) translate(0px, 0px) rotate(0deg); }
        }
        @keyframes nusaPan {
            0%   { transform: scale(1.12) translateX(-3%); }
            50%  { transform: scale(1.12) translateX(3%); }
            100% { transform: scale(1.12) translateX(-3%); }
        }
        @keyframes nusaDolly {
            0%   { transform: scale(1.02); }
            50%  { transform: scale(1.14); }
            100% { transform: scale(1.02); }
        }
        @keyframes nusaAerial {
            0%   { transform: scale(1.12) translate(-2%, -2%); }
            50%  { transform: scale(1.16) translate(2%, 1.5%); }
            100% { transform: scale(1.12) translate(-2%, -2%); }
        }
        @keyframes nusaOrbit {
            0%   { transform: scale(1.1) translate(-2%, 0%) rotate(-0.5deg); }
            50%  { transform: scale(1.13) translate(2%, -1%) rotate(0.5deg); }
            100% { transform: scale(1.1) translate(-2%, 0%) rotate(-0.5deg); }
        }
        @keyframes nusaStatic {
            0%   { transform: scale(1.02); }
            50%  { transform: scale(1.03); }
            100% { transform: scale(1.02); }
        }
        .nusa-motion-handheld { animation: nusaHandheld 8.5s ease-in-out infinite; }
        .nusa-motion-pan      { animation: nusaPan 9s ease-in-out infinite; }
        .nusa-motion-dolly    { animation: nusaDolly 9s ease-in-out infinite; }
        .nusa-motion-aerial   { animation: nusaAerial 10s ease-in-out infinite; }
        .nusa-motion-orbit    { animation: nusaOrbit 9.5s ease-in-out infinite; }
        .nusa-motion-static   { animation: nusaStatic 10s ease-in-out infinite; }
    </style>
@endsection
