@extends('layouts.tv')

@section('title', 'Login Ruang Produksi NusaTV Detik Ambon — ' . $stationName)
@section('meta_description', 'Akses terbatas Ruang Produksi NusaTV Detik Ambon — masukkan password untuk membuka studio produksi digital.')

@section('content')
    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-md px-4">
            <div x-data="{ showPassword: false }"
                class="overflow-hidden rounded-3xl border border-blue-300/25 bg-[#0b0d12]/95 p-6 shadow-2xl shadow-blue-950/70 backdrop-blur-xl sm:p-8">

                <div class="text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#e11d48] via-[#2563eb] to-[#06b6d4] text-white shadow-lg shadow-rose-600/30 ring-1 ring-white/25">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>

                    <div class="mt-4 inline-flex items-center gap-1.5 rounded-full border border-rose-400/35 bg-rose-500/15 px-3 py-1 text-[10px] font-extrabold tracking-widest text-rose-300 uppercase">
                        Akses Terbatas • Tim Redaksi
                    </div>

                    <h1 class="mt-3 font-display text-2xl font-bold text-white">
                        Ruang Produksi NusaTV Detik Ambon
                    </h1>
                    <p class="mt-2 text-xs leading-relaxed text-slate-400">
                        Menu ini dilindungi kata sandi. Silakan masukkan password Ruang Produksi untuk masuk ke studio kreatif digital.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mt-5 rounded-xl border border-emerald-400/35 bg-emerald-500/15 px-4 py-3 text-xs font-semibold text-emerald-200">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-rose-400/40 bg-rose-500/15 px-4 py-3 text-xs font-semibold text-rose-200">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('production.login') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="production_password" class="block text-xs font-bold tracking-wide text-slate-200">
                            Password Ruang Produksi
                        </label>
                        <div class="relative mt-2">
                            <input :type="showPassword ? 'text' : 'password'"
                                id="production_password"
                                name="password"
                                required
                                autofocus
                                autocomplete="current-password"
                                placeholder="Masukkan password akses studio..."
                                class="w-full rounded-xl border border-white/15 bg-[#151820] py-3 pl-4 pr-11 text-sm text-white placeholder-slate-500 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                            <button type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-white transition"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'">
                                <svg x-show="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#e11d48] to-[#2563eb] px-5 py-3 text-xs font-extrabold tracking-wider text-white uppercase shadow-lg shadow-rose-600/30 transition hover:brightness-110">
                        <span>Masuk Ruang Produksi</span>
                        <span>→</span>
                    </button>
                </form>

                <div class="mt-6 border-t border-white/10 pt-4 text-center">
                    <a href="{{ route('home') }}" class="text-xs font-semibold text-blue-300 hover:text-amber-300 transition">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </section>

    <style>
        [class*="bg-[#0b0d12]"] { background-color: rgba(11, 13, 18, 0.96) !important; }
        [class*="bg-[#151820]"] { background-color: #151820 !important; }
    </style>
@endsection
