@extends('layouts.tv')

@section('title', 'Kontak Redaksi — ' . $stationName)

@section('content')
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-8">
                <span class="text-xs font-extrabold tracking-[0.2em] text-crimson-500 uppercase">{{ $redaksiContact?->section_badge ?: 'Layanan Pemirsa & Redaksi' }}</span>
                <h1 class="mt-1 font-display text-3xl font-bold text-white sm:text-4xl">{{ $redaksiContact?->page_title ?: ('Kontak Redaksi ' . $stationName) }}</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-400">
                    {{ $redaksiContact?->page_description ?: ('Kirimkan informasi peristiwa, rilis pers, usulan narasumber Dialog Maluku, kerjasama penyiaran, atau masukan untuk redaksi ' . $stationSubtitle . '.') }}
                </p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-500/40 bg-emerald-500/15 px-5 py-4 text-sm font-semibold text-emerald-200">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                {{-- Contact Form --}}
                <div class="glass-panel rounded-3xl p-6 sm:p-8 lg:col-span-7">
                    <h2 class="font-display text-xl font-bold text-white">Kirim Pesan ke Meja Redaksi</h2>
                    <form action="{{ route('contact.store') }}" method="POST" class="mt-6 space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-bold tracking-wider text-slate-300 uppercase">Nama Lengkap *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                    class="mt-1.5 w-full rounded-xl border border-white/15 bg-broadcast-950 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-crimson-500 focus:outline-none">
                                @error('name') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold tracking-wider text-slate-300 uppercase">Email *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="mt-1.5 w-full rounded-xl border border-white/15 bg-broadcast-950 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-crimson-500 focus:outline-none">
                                @error('email') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-bold tracking-wider text-slate-300 uppercase">Nomor Telepon / WhatsApp</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+62 812..."
                                    class="mt-1.5 w-full rounded-xl border border-white/15 bg-broadcast-950 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-crimson-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold tracking-wider text-slate-300 uppercase">Perihal / Subjek *</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Rilis Berita / Narasumber / Iklan"
                                    class="mt-1.5 w-full rounded-xl border border-white/15 bg-broadcast-950 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-crimson-500 focus:outline-none">
                                @error('subject') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold tracking-wider text-slate-300 uppercase">Pesan Lengkap *</label>
                            <textarea name="message" rows="5" required placeholder="Tuliskan informasi, rilis berita, atau pertanyaan Anda..."
                                class="mt-1.5 w-full rounded-xl border border-white/15 bg-broadcast-950 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-crimson-500 focus:outline-none">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="rounded-xl bg-crimson-600 px-6 py-3 text-xs font-extrabold tracking-wider text-white uppercase shadow-lg shadow-crimson-600/30 hover:bg-crimson-500 transition">
                            Kirim ke Redaksi NUSA TV →
                        </button>
                    </form>
                </div>

                {{-- Studio & Redaksi Info --}}
                <div class="space-y-5 lg:col-span-5">
                    <div class="glass-panel rounded-3xl p-6 sm:p-8">
                        <h2 class="font-display text-xl font-bold text-white">{{ $redaksiContact?->studio_title ?: 'Studio & Kantor Redaksi' }}</h2>
                        <dl class="mt-5 space-y-4 text-sm">
                            <div>
                                <dt class="text-xs font-bold tracking-wider text-crimson-400 uppercase">Alamat Studio</dt>
                                <dd class="mt-1 text-slate-200">{{ $studioAddress }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold tracking-wider text-crimson-400 uppercase">Email Redaksi</dt>
                                <dd class="mt-1 text-slate-200">{{ $redaksiEmail }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold tracking-wider text-crimson-400 uppercase">Telepon Studio</dt>
                                <dd class="mt-1 text-slate-200">{{ $redaksiPhone }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold tracking-wider text-crimson-400 uppercase">WhatsApp Interaktif Siaran</dt>
                                <dd class="mt-1 font-semibold text-emerald-300">{{ $redaksiWhatsapp }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold tracking-wider text-crimson-400 uppercase">Jam Siaran</dt>
                                <dd class="mt-1 text-slate-200">{{ $broadcastHours }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            {{-- Daftar Kru & Tim Redaksi (Otomatis dari Admin -> Kontak & Studio Redaksi) --}}
            @if (! empty($redaksiContact?->crew_list))
                <div class="mt-12">
                    <div class="mb-6">
                        <span class="text-xs font-extrabold tracking-[0.2em] text-amber-300 uppercase">Tim Produksi & Siaran</span>
                        <h2 class="mt-1 font-display text-2xl font-bold text-white">Kru & Redaksi {{ $stationName }}</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                        @foreach ($redaksiContact->crew_list as $crew)
                            <div class="glass-panel flex flex-col items-center rounded-2xl p-6 text-center">
                                @if ($crew['photo_url'])
                                    <img src="{{ $crew['photo_url'] }}" alt="{{ $crew['name'] }}"
                                        class="h-24 w-24 rounded-full object-cover ring-2 ring-amber-300/60 shadow-lg">
                                @else
                                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-[#e11d48] to-[#0c2461] font-display text-2xl font-bold text-white ring-2 ring-white/25 shadow-lg">
                                        {{ collect(explode(' ', $crew['name']))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                                    </div>
                                @endif
                                <h3 class="mt-4 font-display text-base font-bold text-white">{{ $crew['name'] }}</h3>
                                <p class="mt-1 text-xs font-bold tracking-wide text-amber-300 uppercase">{{ $crew['role'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
