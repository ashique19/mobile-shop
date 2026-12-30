@php
    $locale = app()->getLocale();
    $isRtl = in_array($locale, ['ar', 'ur'], true);
    $nameAr = data_get($business?->settings, 'legal_entity.name_ar', 'مؤسسة هيبة سهام التجارية');
    $nameEn = data_get($business?->settings, 'legal_entity.name_en', $business?->name ?? 'Haybat Siham Trading Est.');
    $primaryName = $isRtl ? $nameAr : $nameEn;
    $secondaryName = $isRtl ? $nameEn : $nameAr;
    $logoUrl = data_get($business?->settings, 'theme.logo_url') ?: asset('images/mobile-shop-logo.svg');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('pos.login_title') }} — {{ $primaryName }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/mobile-shop-logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased selection:bg-sky-500/30 selection:text-sky-200">
    <div class="relative flex min-h-screen flex-col justify-center overflow-hidden px-4 py-10 sm:px-6 lg:px-8">
        <!-- Subtle ambient background glow -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -top-32 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-blue-600/20 blur-3xl"></div>
            <div class="absolute -bottom-32 right-1/4 h-80 w-80 rounded-full bg-sky-500/15 blur-3xl"></div>
        </div>

        <div class="relative mx-auto w-full max-w-md">
            <!-- Brand Header -->
            <div class="mb-8 flex flex-col items-center text-center">
                <div class="mb-4 flex h-20 w-20 items-center justify-center rounded-2xl bg-slate-900/90 p-2 shadow-xl shadow-blue-950/50 ring-1 ring-sky-400/25">
                    <img
                        src="{{ $logoUrl }}"
                        alt="{{ $primaryName }}"
                        class="h-full w-full rounded-xl object-contain"
                    >
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-white">
                    {{ $primaryName }}
                </h1>
                @if($secondaryName && $secondaryName !== $primaryName)
                    <p class="mt-1 text-sm font-medium text-slate-400">
                        {{ $secondaryName }}
                    </p>
                @endif
                <div class="mt-3 inline-flex items-center gap-2 rounded-full bg-blue-500/10 px-3 py-1 text-xs font-medium text-sky-300 ring-1 ring-inset ring-sky-400/25">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    <span>{{ $isRtl ? 'نقطة البيع والمحاسبة · متوافق مع ZATCA' : 'Mobile Shop POS & Accounts · ZATCA Ready' }}</span>
                </div>
            </div>

            <!-- Login Card -->
            <div class="rounded-2xl bg-slate-900/85 p-6 shadow-2xl shadow-black/40 ring-1 ring-white/10 backdrop-blur-md sm:p-8">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-white">{{ __('pos.login_title') }}</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        {{ $isRtl ? 'سجّل الدخول للوصول إلى نقطة البيع والمخزون والفواتير.' : 'Sign in to access POS, inventory, and e-invoicing.' }}
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-4 rounded-xl bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300 ring-1 ring-emerald-500/30" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-200">
                            {{ __('pos.email') }}
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="owner@example.test"
                            @class([
                                'mt-1.5 block w-full rounded-xl border bg-slate-950/80 px-4 py-3 text-sm text-white placeholder-slate-500 shadow-sm transition focus:outline-none focus:ring-2',
                                'border-red-500/70 focus:border-red-400 focus:ring-red-500/30' => $errors->has('email'),
                                'border-slate-700/80 focus:border-sky-400 focus:ring-sky-500/30' => ! $errors->has('email'),
                            ])
                            @if($errors->has('email')) aria-invalid="true" @endif
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-red-400" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-200">
                            {{ __('pos.password') }}
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            @class([
                                'mt-1.5 block w-full rounded-xl border bg-slate-950/80 px-4 py-3 text-sm text-white placeholder-slate-500 shadow-sm transition focus:outline-none focus:ring-2',
                                'border-red-500/70 focus:border-red-400 focus:ring-red-500/30' => $errors->has('password'),
                                'border-slate-700/80 focus:border-sky-400 focus:ring-sky-500/30' => ! $errors->has('password'),
                            ])
                            @if($errors->has('password')) aria-invalid="true" @endif
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-red-400" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                        <label class="inline-flex min-h-10 cursor-pointer items-center gap-2 text-slate-300">
                            <input
                                type="checkbox"
                                name="remember"
                                class="h-4 w-4 rounded border-slate-600 bg-slate-950 text-blue-600 focus:ring-sky-500/40"
                            >
                            <span>{{ __('pos.remember') }}</span>
                        </label>
                        <a
                            href="{{ route('admin.password.request') }}"
                            class="inline-flex min-h-10 items-center font-medium text-sky-400 underline-offset-4 transition hover:text-sky-300 hover:underline"
                        >
                            {{ __('auth.forgot_password') }}
                        </a>
                    </div>

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition hover:from-blue-500 hover:to-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/50 focus:ring-offset-2 focus:ring-offset-slate-900 active:scale-[0.99]"
                    >
                        {{ __('pos.sign_in') }}
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <p class="mt-6 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} {{ $primaryName }}
            </p>
        </div>
    </div>
</body>
</html>
