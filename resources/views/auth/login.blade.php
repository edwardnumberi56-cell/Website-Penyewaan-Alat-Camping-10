<x-guest-layout variant="login">
    <div class="min-h-screen bg-slate-50 lg:grid lg:grid-cols-[minmax(0,1.05fr)_minmax(0,.95fr)]">
        <aside class="relative hidden min-h-screen overflow-hidden bg-gradient-to-br from-green-950 via-green-900 to-emerald-800 px-10 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
            <div class="pointer-events-none absolute -right-32 top-20 h-96 w-96 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-16 top-36 h-64 w-64 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-28 -left-20 h-80 w-80 rounded-full bg-lime-300/10 blur-2xl"></div>

            <a href="{{ route('katalog.index') }}" class="relative z-10 inline-flex w-fit items-center gap-3 text-white no-underline">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-white/10 ring-1 ring-white/20">
                    <svg class="h-7 w-7" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <path d="m7 35 11.5-20L30 35M24 35l7-12 10 12M4 39h40" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="m15.5 35 3-5 3 5M29 35l2-3.5 2 3.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="text-2xl font-extrabold tracking-tight">Camp<span class="text-lime-300">Rent</span></span>
            </a>

            <div class="relative z-10 max-w-xl py-12">
                <span class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[.16em] text-green-100">
                    <span class="h-2 w-2 rounded-full bg-lime-300"></span>
                    Petualangan dimulai di sini
                </span>
                <h1 class="text-5xl font-extrabold leading-[1.08] tracking-tight xl:text-6xl">
                    Siap untuk <span class="text-lime-300">menjelajah</span> lebih jauh?
                </h1>
                <p class="mt-6 max-w-lg text-lg leading-8 text-green-50/80">
                    Masuk ke CampRent untuk mengelola penyewaan dan perlengkapan outdoor dengan lebih mudah.
                </p>
                <div class="mt-10 flex flex-wrap gap-3">
                    <span class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-sm font-medium text-green-50">
                        <svg class="h-5 w-5 text-lime-300" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Inventaris terkelola
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-sm font-medium text-green-50">
                        <svg class="h-5 w-5 text-lime-300" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 4 6v5.5c0 4.5 3.1 7.7 8 9.5 4.9-1.8 8-5 8-9.5V6l-8-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Akses yang aman
                    </span>
                </div>
            </div>

            <p class="relative z-10 mb-0 text-sm text-green-100/65">Explore More, Rent Better.</p>
        </aside>

        <main class="flex min-h-screen flex-col justify-center px-5 py-10 sm:px-8 lg:px-12 xl:px-20">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('katalog.index') }}" class="mb-8 inline-flex items-center gap-2 text-xl font-extrabold tracking-tight text-green-900 no-underline lg:hidden">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-green-100 text-green-800">
                        <svg class="h-6 w-6" viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="m7 35 11.5-20L30 35M24 35l7-12 10 12M4 39h40" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    Camp<span class="text-emerald-600">Rent</span>
                </a>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/70 sm:p-9">
                    <div class="mb-7">
                        <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-green-800">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 4 6v5.5c0 4.5 3.1 7.7 8 9.5 4.9-1.8 8-5 8-9.5V6l-8-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Portal CampRent
                        </span>
                        <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900">Selamat datang kembali</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Masuk menggunakan email dan password akun Anda.</p>
                    </div>

                    <x-auth-session-status class="mb-5 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-800" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" data-login-form>
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                       class="block w-full rounded-xl border border-slate-300 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10"
                                       placeholder="nama@email.com" aria-describedby="email-error">
                            </div>
                            <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
                        </div>

                        <div class="mt-5">
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                                @if (Route::has('password.request'))
                                    <a class="text-xs font-semibold text-emerald-700 underline-offset-4 hover:text-green-900 hover:underline focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                                       href="{{ route('password.request') }}">Lupa password?</a>
                                @endif
                            </div>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 4v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                                </span>
                                <input id="password" name="password" type="password" required autocomplete="current-password"
                                       class="block w-full rounded-xl border border-slate-300 bg-white py-3 pl-11 pr-12 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10"
                                       placeholder="Masukkan password" aria-describedby="password-error">
                                <button type="button" class="absolute inset-y-0 right-0 inline-flex items-center px-3.5 text-slate-400 transition hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-600"
                                        data-password-toggle="password" aria-controls="password" aria-label="Tampilkan password" aria-pressed="false">
                                    <svg data-eye-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6-9.75-6-9.75-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                                    <svg data-eye-closed class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" hidden><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.25 0 9.75 6 9.75 6a16.9 16.9 0 0 1-3.2 3.8M6.2 6.8C3.6 8.4 2.25 12 2.25 12s3.5 6 9.75 6c1.2 0 2.3-.22 3.3-.6"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                                </button>
                            </div>
                            <x-input-error id="password-error" :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
                        </div>

                        <label for="remember_me" class="mt-5 inline-flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                            <input id="remember_me" type="checkbox" name="remember" value="1" @checked(old('remember'))
                                   class="h-4 w-4 rounded border-slate-300 text-emerald-700 shadow-sm focus:ring-emerald-600">
                            Ingat saya
                        </label>

                        <button type="submit" data-login-submit
                                class="mt-6 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-700/20 transition hover:-translate-y-0.5 hover:bg-green-900 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-emerald-700/25 disabled:cursor-wait disabled:opacity-75">
                            <svg data-login-spinner class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true" hidden><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"/></svg>
                            <span data-login-label>Masuk ke Akun</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </form>

                    @if (Route::has('register'))
                        <p class="mt-6 text-center text-sm text-slate-500">
                            Belum memiliki akun?
                            <a href="{{ route('register') }}" class="font-bold text-emerald-700 underline-offset-4 hover:text-green-900 hover:underline">Daftar sekarang</a>
                        </p>
                    @endif
                </div>

                <p class="mt-6 text-center text-xs text-slate-400">Dengan masuk, Anda menyetujui ketentuan penggunaan CampRent.</p>
            </div>
        </main>
    </div>
</x-guest-layout>
