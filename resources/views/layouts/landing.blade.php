<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <title>@yield('title', 'Beranda') | {{ config('app.name') }}</title>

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

    {{-- ANIMASI CUSTOMER --}}
    <style>
        /* Transisi tombol */
        .customer-site main button,
        .customer-site main a[class*="rounded"][class*="bg-"],
        .customer-site main a[class*="rounded"][class*="border-"] {
            transition:
                transform 0.2s ease,
                background-color 0.2s ease,
                color 0.2s ease,
                box-shadow 0.2s ease;
        }

        /* Efek hover tombol */
        @media (hover: hover) {

            .customer-site main button:hover:not(:disabled),
            .customer-site main a[class*="rounded"][class*="bg-"]:hover,
            .customer-site main a[class*="rounded"][class*="border-"]:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(242, 185, 92, 0.15);
            }
        }

        /* Efek ketika tombol diklik */
        .customer-site main button:active:not(:disabled),
        .customer-site main a[class*="rounded"][class*="bg-"]:active,
        .customer-site main a[class*="rounded"][class*="border-"]:active {
            transform: scale(0.97);
        }

        /* Transisi card */
        .customer-site main section[class*="bg-black/60"],
        .customer-site main div[class*="bg-black/60"] {
            transition:
                transform 0.25s ease,
                border-color 0.25s ease,
                box-shadow 0.25s ease;
        }

        /* Efek hover card */
        @media (hover: hover) {

            .customer-site main section[class*="bg-black/60"]:hover,
            .customer-site main div[class*="bg-black/60"]:hover {
                transform: translateY(-3px);
                border-color: rgba(242, 185, 92, 0.45);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            }
        }

        /* Menghormati pengaturan reduced motion */
        @media (prefers-reduced-motion: reduce) {

            .customer-site main button,
            .customer-site main a,
            .customer-site main section,
            .customer-site main div {
                transition: none !important;
                transform: none !important;
            }
        }

        /* ANIMASI MUNCUL SAAT SCROLL */
        .customer-site .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease,
                transform 0.6s ease;
        }

        .customer-site .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .customer-site .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>

    @include('partials.responsive')

    @vite('resources/css/animations.css')

    @stack('head')
</head>

<body class="customer-site font-sans text-white bg-ink overflow-x-hidden">

    {{-- Latar belakang: elemen fixed agar konsisten di desktop & ponsel (bg-fixed bermasalah di iOS) --}}
    <div aria-hidden="true" class="fixed inset-0 -z-10 bg-cover bg-center"
        style="background-image: url('{{ asset(trim($__env->yieldContent('bg')) ?: 'images/hero.jpg') }}')"></div>

    <div class="min-h-screen">

        <div class="min-h-screen @yield('overlay', 'bg-gradient-to-r from-black/85 via-black/60 to-black/30')">

            {{-- NAVBAR --}}
            @php
                $navLinks = [
                    ['Beranda', route('home'), request()->routeIs('home')],
                    ['Layanan & Produk', route('catalog'), request()->routeIs('catalog')],
                ];
                if (auth()->check()) {
                    if (auth()->user()->isPelanggan()) {
                        $navLinks[] = ['Booking', route('booking.create'), request()->routeIs('booking.*')];
                        $navLinks[] = ['Pesanan Saya', route('orders.index'), request()->routeIs('orders.*')];
                    } else {
                        $navLinks[] = ['Panel ' . ucfirst(auth()->user()->role), auth()->user()->homeUrl(), false];
                    }
                    
                    $navLinks[] = ['Akun', route('account.edit'), request()->routeIs('account.*')];
                }
            @endphp
            <header data-site-header class="sticky top-0 z-50 bg-black/70 backdrop-blur border-b border-white/15">

                <div class="max-w-6xl mx-auto px-4 h-16 md:h-[72px] flex items-center justify-between gap-3">

                    <a href="{{ route('home') }}"
                        class="flex items-center gap-2 sm:gap-3 min-w-0 text-gold font-semibold tracking-wide">

                        <i data-lucide="scissors" class="w-6 h-6 sm:w-7 sm:h-7 shrink-0"></i>
                        <span class="truncate text-sm sm:text-base">KITING'S BARBERSHOP</span>

                    </a>

                    {{-- Menu desktop & tablet --}}
                    <nav class="hidden lg:flex items-center gap-4 text-sm" aria-label="Menu utama">

                        <a href="{{ route('home') }}" class="hover:text-gold">
                            Beranda
                        </a>

                        <a href="{{ route('catalog') }}" class="hover:text-gold">
                            Layanan &amp; Produk
                        </a>

                        @auth

                            @if (auth()->user()->isPelanggan())
                                <a href="{{ route('booking.create') }}" class="hover:text-gold">
                                    Booking
                                </a>

                                <a href="{{ route('orders.index') }}" class="hover:text-gold">
                                    Pesanan Saya
                                </a>
                            @else
                                <a href="{{ auth()->user()->homeUrl() }}" class="hover:text-gold">
                                    Panel {{ ucfirst(auth()->user()->role) }}
                                </a>
                            @endif

                      
                                <a href="{{ route('account.edit') }}" class="hover:text-gold">
                                    Akun
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    
                                    <button
                                    class="px-4 py-1.5 rounded-full border border-gold text-gold hover:bg-gold hover:text-black">
                                    Keluar
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                                class="px-4 py-1.5 rounded-full border border-white/70 hover:border-gold hover:text-gold">
                                Login
                            </a>

                            <a href="{{ route('register') }}"
                                class="px-4 py-1.5 rounded-full bg-gold text-black font-semibold hover:opacity-90">
                                Daftar
                            </a>

                        @endauth

                    </nav>

                    {{-- Tombol hamburger (ponsel) --}}
                    <button type="button" id="nav-toggle"
                        class="lg:hidden shrink-0 inline-flex items-center justify-center w-11 h-11 -mr-2 rounded-lg text-white hover:text-gold hover:bg-white/10"
                        aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu">
                        <svg data-icon="open" xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="4" y1="7" x2="20" y2="7" />
                            <line x1="4" y1="12" x2="20" y2="12" />
                            <line x1="4" y1="17" x2="20" y2="17" />
                        </svg>
                        <svg data-icon="close" class="hidden" xmlns="http://www.w3.org/2000/svg" width="26"
                            height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="6" y1="6" x2="18" y2="18" />
                            <line x1="18" y1="6" x2="6" y2="18" />
                        </svg>
                    </button>

                </div>

                {{-- Menu ponsel (dropdown) --}}
                <div id="mobile-menu"
                    class="hidden lg:hidden border-t border-white/10 bg-black/95 max-h-[calc(100svh-4rem)] overflow-y-auto">
                    <nav class="max-w-6xl mx-auto px-4 py-3 flex flex-col gap-1" aria-label="Menu ponsel">
                        @foreach ($navLinks as [$label, $url, $active])
                            <a href="{{ $url }}" @if ($active) aria-current="page" @endif
                                class="flex items-center min-h-[48px] px-3 rounded-lg text-base {{ $active ? 'bg-gold/15 text-gold font-semibold' : 'text-white/90 hover:bg-white/10 hover:text-gold' }}">
                                {{ $label }}
                            </a>
                        @endforeach

                        <div class="mt-2 pt-3 border-t border-white/10">
                            @auth
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        class="w-full min-h-[48px] rounded-full border border-gold text-gold font-semibold hover:bg-gold hover:text-black">
                                        Keluar
                                    </button>
                                </form>
                            @else
                                <div class="grid grid-cols-2 gap-3">
                                    <a href="{{ route('login') }}"
                                        class="flex items-center justify-center min-h-[48px] rounded-full border border-white/70 hover:border-gold hover:text-gold">Login</a>
                                    <a href="{{ route('register') }}"
                                        class="flex items-center justify-center min-h-[48px] rounded-full bg-gold text-black font-semibold hover:opacity-90">Daftar</a>
                                </div>
                            @endauth
                        </div>
                    </nav>
                </div>
            </header>

            {{-- KONTEN --}}
            <main class="max-w-6xl mx-auto px-4 pb-12">

                @include('partials.flash')

                @yield('content')

            </main>

        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>

    <script>
        (function() {
            var btn = document.getElementById('nav-toggle');
            var menu = document.getElementById('mobile-menu');
            if (!btn || !menu) return;

            function setOpen(open) {
                menu.classList.toggle('hidden', !open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                btn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
                btn.querySelector('[data-icon="open"]').classList.toggle('hidden', open);
                btn.querySelector('[data-icon="close"]').classList.toggle('hidden', !open);
            }

            btn.addEventListener('click', function() {
                setOpen(btn.getAttribute('aria-expanded') !== 'true');
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
                    setOpen(false);
                    btn.focus();
                }
            });
            window.matchMedia('(min-width: 1024px)').addEventListener('change', function(e) {
                if (e.matches) setOpen(false);
            });
        })();
    </script>

    @vite('resources/js/animations.js')

    @stack('scripts')

</body>

</html>
