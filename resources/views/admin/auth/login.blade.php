<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Universitas Maritim Nusantara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex flex-col justify-between">

<main class="flex-1 flex items-center justify-center px-gutter-lg py-12">
    <div class="w-full max-w-md bg-light-surface-container-lowest rounded-2xl p-gutter-xl shadow-lg border border-light-outline-variant/60 flex flex-col gap-gutter-lg">
        <div class="flex flex-col items-center text-center gap-gutter-sm">
            <span class="w-14 h-14 rounded-full bg-sea-teal text-light-on-primary flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[28px]" aria-hidden="true">sailing</span>
            </span>
            <div>
                <h1 class="font-headline text-headline-md text-dark-teal">Portal Admin UMN</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">Masuk untuk mengelola berita, pelatihan bahari, dan jadwal kapal latih.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-md border border-light-error/20 bg-light-error-container text-light-on-error-container px-gutter-md py-3 font-body text-body-sm" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-md border border-success/20 bg-success-container text-on-success-container px-gutter-md py-3 font-body text-body-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-gutter-md">
            @csrf
            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-dark-teal">Email Institusi</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@maritim.test" inputmode="email" autocomplete="email" required autofocus
                           class="w-full rounded-md bg-light-surface border border-light-outline-variant pl-10 pr-gutter-md py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">
                </div>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-dark-teal">Kata Sandi</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
                    <input id="admin-password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required
                           class="w-full rounded-md bg-light-surface border border-light-outline-variant pl-10 pr-11 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">
                    <button id="toggle-pass" type="button" aria-label="Tampilkan kata sandi" class="absolute right-3 text-light-on-surface-variant hover:text-dark-teal">
                        <span id="toggle-icon" class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                    </button>
                </div>
            </label>

            <div class="flex items-center justify-between gap-gutter-sm">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-light-outline-variant text-sea-teal focus:ring-sea-teal">
                    <span class="font-body text-body-sm text-light-on-surface-variant">Ingat perangkat ini</span>
                </label>
                <span class="font-label text-label-md text-light-outline">Akses internal UMN</span>
            </div>

            <button type="submit" class="mt-2 w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change">
                <span class="text-label-lg font-label">Masuk ke Dashboard</span>
            </button>
        </form>

        <div class="pt-gutter-md border-t border-light-outline-variant/60 flex items-center justify-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-light-primary hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                Kembali ke Portal Publik
            </a>
        </div>
    </div>
</main>

<div class="w-full overflow-hidden leading-none text-sea-soft" aria-hidden="true">
    <svg viewBox="0 0 1440 72" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-16 block">
        <path d="M0 32C240 72 480 0 720 32C960 64 1200 12 1440 36V72H0V32Z" fill="currentColor"></path>
    </svg>
</div>

<script>
    (function () {
        const btn = document.getElementById('toggle-pass');
        const input = document.getElementById('admin-password');
        const icon = document.getElementById('toggle-icon');
        if (!btn || !input || !icon) return;
        btn.addEventListener('click', function () {
            const isPass = input.type === 'password';
            input.type = isPass ? 'text' : 'password';
            icon.textContent = isPass ? 'visibility_off' : 'visibility';
            btn.setAttribute('aria-label', isPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    })();
</script>

</body>
</html>
