<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LokaMentor - Temukan Guru Les dan Mentor di Seluruh Indonesia</title>
    <meta name="description" content="LokaMentor menghubungkan guru les dan mentor kursus dengan murid di berbagai daerah di Indonesia, secara daring maupun tatap muka.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased">

    {{-- ===== NAVBAR ===== --}}
    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <a href="#hero" class="flex items-center gap-2 text-lg font-bold text-teal-700">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-teal-600 text-white">L</span>
                LokaMentor
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                <a href="#hero" class="hover:text-teal-700">Mulai Sekarang!</a>
                <a href="#fitur" class="hover:text-teal-700">Fitur</a>
                <a href="#kontak" class="hover:text-teal-700">Kontak</a>
            </nav>

            <div class="flex items-center gap-2 text-sm font-medium">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-teal-600 px-4 py-2 text-white hover:bg-teal-700">Dasbor</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-slate-700 hover:text-teal-700">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-lg bg-teal-600 px-4 py-2 text-white hover:bg-teal-700">Daftar</a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <main>

        {{-- ===== HERO ===== --}}
        <section id="hero" class="relative overflow-hidden bg-gradient-to-b from-teal-50 to-white">
            <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 md:grid-cols-2 md:py-24">
                <div>
                    <span class="inline-block rounded-full bg-teal-100 px-3 py-1 text-xs font-semibold text-teal-800">
                        Untuk guru les &amp; mentor kursus di seluruh Indonesia
                    </span>
                    <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                        Temukan murid.<br>
                        <span class="text-teal-600">Kembangkan kelasmu.</span>
                    </h1>
                    <p class="mt-5 max-w-xl text-lg text-slate-600">
                        LokaMentor mempertemukan guru les dan mentor dengan murid di daerahnya, baik belajar daring
                        maupun tatap muka. Kelola profil, jadwal, dan murid dalam satu tempat yang mudah dipakai.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-xl bg-teal-600 px-6 py-3 text-center font-semibold text-white shadow-sm hover:bg-teal-700">
                                Daftar sebagai Guru
                            </a>
                            <a href="{{ route('register') }}" class="rounded-xl border border-slate-300 bg-white px-6 py-3 text-center font-semibold text-slate-800 hover:border-teal-600 hover:text-teal-700">
                                Cari Mentor
                            </a>
                        @endif
                    </div>
                    <p class="mt-4 text-sm text-slate-500">Gratis untuk mulai. Tanpa perlu keahlian teknis.</p>
                </div>

                {{-- Ilustrasi tampilan pencarian (contoh visual, bukan data nyata) --}}
                <div class="relative">
                    <div class="absolute -inset-4 rounded-3xl bg-teal-200/40 blur-2xl"></div>
                    <div class="relative rounded-2xl border border-slate-200 bg-white p-5 shadow-xl">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Contoh tampilan pencarian</p>

                        <div class="mt-3 flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-3 text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                            <span class="text-sm">Mata pelajaran atau keahlian</span>
                        </div>
                        <div class="mt-3 flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-3 text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.66 16.66L13.41 20.9a2 2 0 01-2.82 0l-4.25-4.24a8 8 0 1111.32 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-sm">Kota atau kabupaten kamu</span>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2 text-xs font-medium">
                            <span class="rounded-full bg-teal-50 px-3 py-1 text-teal-700">Daring</span>
                            <span class="rounded-full bg-teal-50 px-3 py-1 text-teal-700">Tatap muka</span>
                            <span class="rounded-full bg-amber-50 px-3 py-1 text-amber-700">Terdekat</span>
                        </div>

                        <div class="mt-5 space-y-3">
                            <div class="h-14 rounded-xl bg-slate-100"></div>
                            <div class="h-14 rounded-xl bg-slate-100"></div>
                            <div class="h-14 w-4/5 rounded-xl bg-slate-100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== FITUR ===== --}}
        <section id="fitur" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-20">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-slate-900">Semua yang kamu butuhkan, di satu tempat</h2>
                <p class="mt-3 text-slate-600">Dirancang sederhana supaya nyaman dipakai oleh guru dan murid, termasuk dari HP.</p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 p-6">
                    <div class="grid h-11 w-11 place-items-center rounded-xl bg-teal-100 text-teal-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold">Profil guru yang meyakinkan</h3>
                    <p class="mt-2 text-sm text-slate-600">Tampilkan keahlian, pengalaman, tarif, dan cara mengajarmu agar murid mudah memilih.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 p-6">
                    <div class="grid h-11 w-11 place-items-center rounded-xl bg-teal-100 text-teal-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.66 16.66L13.41 20.9a2 2 0 01-2.82 0l-4.25-4.24a8 8 0 1111.32 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold">Cari berdasarkan wilayah</h3>
                    <p class="mt-2 text-sm text-slate-600">Temukan mentor di kota atau kecamatanmu, atau pilih belajar daring dari mana saja.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 p-6">
                    <div class="grid h-11 w-11 place-items-center rounded-xl bg-teal-100 text-teal-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold">Jadwal dan booking</h3>
                    <p class="mt-2 text-sm text-slate-600">Atur jadwal mengajar dan terima permintaan sesi tanpa bolak-balik chat.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 p-6">
                    <div class="grid h-11 w-11 place-items-center rounded-xl bg-teal-100 text-teal-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m3 6V7m3 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold">Dasbor yang mudah</h3>
                    <p class="mt-2 text-sm text-slate-600">Guru dan murid punya dasbor sendiri untuk melihat jadwal, murid, dan aktivitas.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 p-6">
                    <div class="grid h-11 w-11 place-items-center rounded-xl bg-teal-100 text-teal-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold">Impor data murid dari template</h3>
                    <p class="mt-2 text-sm text-slate-600">Sudah punya murid? Unggah daftar mereka lewat template Excel, tidak perlu input satu per satu.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 p-6">
                    <div class="flex items-start justify-between">
                        <div class="grid h-11 w-11 place-items-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">Segera hadir</span>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold">Pembayaran online</h3>
                    <p class="mt-2 text-sm text-slate-600">Terima pembayaran sesi secara online dengan aman, langsung dari platform.</p>
                </div>
            </div>
        </section>

        {{-- ===== CTA ===== --}}
        <section id="cta" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-20">
            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl bg-teal-600 p-8 text-white">
                    <h3 class="text-2xl font-bold">Untuk Guru dan Mentor</h3>
                    <ul class="mt-5 space-y-3 text-teal-50">
                        <li class="flex gap-3"><span aria-hidden="true">&#10003;</span> Baru mulai atau sudah punya murid, semua bisa bergabung</li>
                        <li class="flex gap-3"><span aria-hidden="true">&#10003;</span> Dikenal murid di daerahmu, bahkan di luar kotamu</li>
                        <li class="flex gap-3"><span aria-hidden="true">&#10003;</span> Kelola jadwal dan data murid lebih rapi</li>
                    </ul>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="mt-7 inline-block rounded-xl bg-white px-5 py-3 font-semibold text-teal-700 hover:bg-teal-50">Gabung sebagai Guru</a>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-8">
                    <h3 class="text-2xl font-bold text-slate-900">Untuk Murid dan Orang Tua</h3>
                    <ul class="mt-5 space-y-3 text-slate-600">
                        <li class="flex gap-3"><span class="text-teal-600" aria-hidden="true">&#10003;</span> Cari guru sesuai mata pelajaran dan lokasi</li>
                        <li class="flex gap-3"><span class="text-teal-600" aria-hidden="true">&#10003;</span> Pilih belajar daring atau tatap muka</li>
                        <li class="flex gap-3"><span class="text-teal-600" aria-hidden="true">&#10003;</span> Lihat profil dan jadwal sebelum memutuskan</li>
                    </ul>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="mt-7 inline-block rounded-xl bg-teal-600 px-5 py-3 font-semibold text-white hover:bg-teal-700">Cari Mentor</a>
                    @endif
                </div>
            </div>
        </section>

        {{-- ===== KONTAK ===== --}}
        @php
            $waNumber = '6287760505000';
            $waText = 'Hi! Aku ada pertanyaan tentang LokaMentor, perkenalkan namaku (Isi Nama Anda)';
            $waLink = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waText);
        @endphp
        <section id="kontak" class="bg-gradient-to-r from-teal-700 to-teal-600">
            <div class="mx-auto max-w-4xl px-4 py-16 text-center sm:px-6">
                <h2 class="text-3xl font-bold text-white">Ada pertanyaan tentang LokaMentor?</h2>
                <p class="mt-3 text-teal-50">Hubungi kami lewat WhatsApp, kami senang membantu.</p>
                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                   class="mt-7 inline-flex items-center gap-2 rounded-xl bg-white px-7 py-3 font-semibold text-teal-700 hover:bg-teal-50">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6l1.4-4.2A8 8 0 1112 20a8 8 0 01-3.8-.95L4 20z"/></svg>
                    Chat via WhatsApp
                </a>
            </div>
        </section>
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="border-t border-slate-100">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:px-6">
            <p>&copy; {{ date('Y') }} LokaMentor. Hak cipta dilindungi.</p>
            <p>Platform mentor lokal untuk seluruh Indonesia</p>
        </div>
    </footer>

</body>
</html>