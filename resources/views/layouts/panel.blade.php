<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') | {{ config('app.name') }}</title>

    {{-- Font & warna disamakan dengan landing (layouts/landing.blade.php) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: '#F2B95C',
                        ink: '#140E0A'
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        /* Form control bertema gelap, sama gaya dengan landing */
        .panel-site input:not([type=checkbox]):not([type=radio]):not([type=hidden]):not([type=file]),
        .panel-site select,
        .panel-site textarea {
            background-color: rgba(0, 0, 0, 0.4);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.2);
            border-radius: 0.5rem;
            color-scheme: dark;
        }

        .panel-site input:focus,
        .panel-site select:focus,
        .panel-site textarea:focus {
            outline: none;
            border-color: #F2B95C;
            box-shadow: 0 0 0 1px #F2B95C;
        }

        .panel-site input[type=checkbox],
        .panel-site input[type=radio] {
            accent-color: #F2B95C;
        }

        .panel-site select option {
            background: #140E0A;
            color: #fff;
        }

        .panel-site input[type=file]::file-selector-button {
            margin-right: .75rem;
            padding: .35rem .9rem;
            border-radius: 9999px;
            border: 1px solid rgba(242, 185, 92, .7);
            background: transparent;
            color: #F2B95C;
            cursor: pointer;
        }

        /* Transisi card & tombol seperti landing */
        .panel-site main button,
        .panel-site main a[class*="rounded"] {
            transition: transform .2s ease, background-color .2s ease, color .2s ease, box-shadow .2s ease, opacity .2s ease;
        }

        @media (hover: hover) {
            .panel-site main button:hover:not(:disabled) {
                transform: translateY(-1px);
            }
        }

        .panel-site main button:active:not(:disabled) {
            transform: scale(.97);
        }

        @media (prefers-reduced-motion: reduce) {
            .panel-site * {
                transition: none !important;
                transform: none !important;
            }
        }

        /* Pagination bawaan Laravel */
        .panel-site nav[role=navigation] {
            color: rgba(255, 255, 255, .7);
        }

        .panel-site nav[role=navigation] a,
        .panel-site nav[role=navigation] span[aria-current]>span,
        .panel-site nav[role=navigation] span[aria-disabled]>span {
            background-color: rgba(0, 0, 0, .4) !important;
            border-color: rgba(255, 255, 255, .15) !important;
            color: rgba(255, 255, 255, .8) !important;
        }

        .panel-site nav[role=navigation] span[aria-current]>span {
            color: #F2B95C !important;
            border-color: #F2B95C !important;
        }

        .panel-site nav[role=navigation] p {
            color: rgba(255, 255, 255, .6) !important;
        }

        /* ===== Penyesuaian otomatis untuk view lama (tanpa edit file view) ===== */
        .panel-site .bg-white {
            background-color: rgba(0, 0, 0, .4) !important;
            color: #fff;
            border-radius: .75rem;
        }

        .panel-site .border-stone-200 {
            border-color: rgba(255, 255, 255, .15) !important;
        }

        .panel-site .border-stone-100 {
            border-color: rgba(255, 255, 255, .10) !important;
        }

        .panel-site .border-stone-300 {
            border-color: rgba(255, 255, 255, .20) !important;
        }

        .panel-site .text-stone-500 {
            color: rgba(255, 255, 255, .60) !important;
        }

        .panel-site .text-stone-600 {
            color: rgba(255, 255, 255, .70) !important;
        }

        .panel-site .text-brand,
        .panel-site .hover\:text-brand:hover {
            color: #F2B95C !important;
        }

        .panel-site .bg-brand {
            background-color: #F2B95C !important;
            color: #000 !important;
            border-radius: 9999px;
        }

        .panel-site .bg-brand.text-white {
            color: #000 !important;
        }

        .panel-site .border-brand {
            border-color: rgba(242, 185, 92, .7) !important;
            border-radius: 9999px;
        }

        .panel-site .bg-brand-soft {
            background-color: rgba(255, 255, 255, .05) !important;
            color: #F2B95C;
        }

        .panel-site .hover\:bg-brand-soft:hover {
            background-color: rgba(242, 185, 92, .10) !important;
        }

        .panel-site .bg-stone-200 {
            background-color: rgba(255, 255, 255, .10) !important;
        }

        .panel-site .text-red-600 {
            color: #f87171 !important;
        }

        .panel-site h1,
        .panel-site h2 {
            font-family: "Playfair Display", serif;
        }

        .panel-site h1 {
            color: #fff;
        }

        .panel-site thead {
            color: #F2B95C;
        }

        /* Cetak / simpan PDF: balik ke putih agar hemat tinta */
        @media print {
            .no-print {
                display: none !important;
            }

            body.panel-site {
                background: #fff !important;
                color: #000 !important;
            }

            .panel-site main,
            .panel-site main * {
                background: transparent !important;
                color: #000 !important;
                border-color: #ccc !important;
                box-shadow: none !important;
            }
        }
    </style>
    @include('partials.responsive')
    @stack('head')
</head>

@php
    $role = auth()->user()->role;
    $menu =
        $role === 'admin'
            ? [
                ['Dashboard', 'admin.dashboard', route('admin.dashboard'), 'layout-dashboard'],
                ['Kelola Pesanan', 'admin.orders.*', route('admin.orders.index'), 'clipboard-list'],
                ['Kelola Layanan', 'admin.services.*', route('admin.services.index'), 'scissors'],
                ['Kelola Produk', 'admin.products.*', route('admin.products.index'), 'package'],
                ['Jam &amp; Slot', 'admin.schedule*', route('admin.schedule'), 'clock'],
            ]
            : [
                ['Dashboard', 'owner.dashboard', route('owner.dashboard'), 'layout-dashboard'],
                ['Laporan', 'owner.reports*', route('owner.reports'), 'chart-column'],
            ];

    // Menu pengaturan akun untuk admin dan owner
    $menu[] = ['Pengaturan Akun', 'account.*', route('account.edit'), 'settings'];
@endphp

<body class="panel-site font-sans text-white bg-ink min-h-screen">

    {{-- TOP BAR (tablet & ponsel): tombol drawer --}}
    <header
        class="no-print lg:hidden sticky top-0 z-40 h-14 px-3 flex items-center justify-between gap-3 bg-black/90 backdrop-blur border-b border-white/15">
        <a href="{{ route('home') }}" class="flex items-center gap-2 min-w-0 text-gold font-semibold tracking-wide">
            <i data-lucide="scissors" class="w-5 h-5 shrink-0"></i>
            <span class="truncate">KITING'S</span>
            <span class="hidden sm:inline text-xs font-normal text-white/60 truncate">&middot;
                {{ ucfirst($role) }}</span>
        </a>
        <button type="button" id="drawer-open" aria-controls="panel-drawer" aria-expanded="false"
            aria-label="Buka menu"
            class="shrink-0 inline-flex items-center justify-center w-11 h-11 -mr-1 rounded-lg text-white hover:text-gold hover:bg-white/10">
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="4" y1="7" x2="20" y2="7" />
                <line x1="4" y1="12" x2="20" y2="12" />
                <line x1="4" y1="17" x2="20" y2="17" />
            </svg>
        </button>
    </header>

    {{-- Latar gelap di belakang drawer --}}
    <div id="drawer-backdrop" class="no-print hidden lg:hidden fixed inset-0 z-40 bg-black/70" aria-hidden="true"></div>

    <div class="flex flex-col lg:flex-row lg:min-h-screen">

        {{-- SIDEBAR: drawer di tablet/ponsel, sidebar tetap di desktop --}}
        <aside id="panel-drawer"
            class="no-print fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] -translate-x-full transition-transform duration-200 ease-out bg-ink border-r border-white/15 overflow-y-auto
                  lg:static lg:z-auto lg:translate-x-0 lg:w-60 lg:max-w-none lg:bg-black/70 lg:backdrop-blur lg:min-h-screen lg:shrink-0 lg:sticky lg:top-0 lg:h-screen">
            <div class="px-4 py-5 border-b border-white/15 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 text-gold font-semibold tracking-wide">
                        <i data-lucide="scissors" class="w-6 h-6"></i>
                        KITING'S
                    </a>
                    <div class="mt-2 text-xs text-white/60 break-words">{{ ucfirst($role) }} &middot;
                        {{ auth()->user()->name }}</div>
                </div>
                <button type="button" id="drawer-close" aria-label="Tutup menu"
                    class="lg:hidden shrink-0 inline-flex items-center justify-center w-10 h-10 -mr-2 -mt-1 rounded-lg text-white/80 hover:text-gold hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <line x1="6" y1="6" x2="18" y2="18" />
                        <line x1="18" y1="6" x2="6" y2="18" />
                    </svg>
                </button>
            </div>
            <nav class="p-3 flex flex-col gap-1 text-sm" aria-label="Menu panel">
                @foreach ($menu as [$label, $pattern, $url, $icon])
                    @php $active = request()->routeIs($pattern); @endphp
                    <a href="{{ $url }}" @if ($active) aria-current="page" @endif
                        class="flex items-center gap-3 px-3 py-3 lg:py-2 rounded-lg whitespace-nowrap {{ $active ? 'bg-gold text-black font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-gold' }}">
                        <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>{!! $label !!}
                    </a>
                @endforeach

                <div class="my-2 border-t border-white/15"></div>

                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 px-3 py-3 lg:py-2 rounded-lg whitespace-nowrap text-white/80 hover:bg-white/10 hover:text-gold">
                    <i data-lucide="globe" class="w-4 h-4"></i>Lihat Website
                </a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button
                        class="w-full flex items-center gap-3 text-left px-3 py-3 lg:py-2 rounded-lg whitespace-nowrap text-white/80 hover:bg-white/10 hover:text-gold">
                        <i data-lucide="log-out" class="w-4 h-4"></i>Keluar
                    </button>
                </form>
            </nav>
        </aside>

        {{-- KONTEN --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0 bg-gradient-to-br from-ink via-ink to-black">
            <div class="no-print">@include('partials.flash')</div>
            @yield('content')
        </main>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
    <script>
        (function() {
            var drawer = document.getElementById('panel-drawer');
            var backdrop = document.getElementById('drawer-backdrop');
            var openBtn = document.getElementById('drawer-open');
            var closeBtn = document.getElementById('drawer-close');
            if (!drawer || !openBtn) return;
            var desktop = window.matchMedia('(min-width: 1024px)');

            function setOpen(open) {
                drawer.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                document.body.classList.toggle('overflow-hidden', open);
                openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) {
                    var first = drawer.querySelector('a');
                    if (first) first.focus({
                        preventScroll: true
                    });
                }
            }

            openBtn.addEventListener('click', function() {
                setOpen(true);
            });
            if (closeBtn) closeBtn.addEventListener('click', function() {
                setOpen(false);
                openBtn.focus();
            });
            backdrop.addEventListener('click', function() {
                setOpen(false);
            });
            drawer.addEventListener('click', function(e) {
                if (e.target.closest('a') && !desktop.matches) setOpen(false);
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    setOpen(false);
                }
            });
            desktop.addEventListener('change', function(e) {
                if (e.matches) setOpen(false);
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
