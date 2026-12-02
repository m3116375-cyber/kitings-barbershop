@extends('layouts.landing')
@section('title', 'Verifikasi E-mail')
@section('bg', 'images/hero.jpg')
@section('overlay', 'bg-black/75')
@section('content')
    <section class="min-h-[calc(100svh-64px)] md:min-h-[calc(100svh-72px)] flex items-center justify-center py-6 sm:py-10">
        <div
            class="w-full max-w-md bg-black/70 backdrop-blur border border-white/15 rounded-2xl p-5 sm:p-8 shadow-2xl text-center">
            <h1 class="font-serif font-bold text-2xl">Verifikasi <span class="text-gold">E-mail</span></h1>
            <p class="mt-3 text-white/80 text-sm leading-relaxed">
                Kami telah mengirim tautan verifikasi ke
                <span class="font-semibold text-gold break-all">{{ auth()->user()->email }}</span>.
                Buka e-mail tersebut dan tekan tautannya agar akun Anda aktif. Periksa juga folder Spam.
            </p>
            <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
                @csrf
                <button class="w-full rounded-lg bg-gold py-3 font-bold text-black hover:opacity-90">Kirim Ulang
                    Tautan</button>
            </form>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button class="w-full min-h-[44px] text-sm text-white/60 hover:text-gold">Keluar</button>
            </form>
        </div>
    </section>
@endsection
