@extends(auth()->user()->isPelanggan() ? 'layouts.landing' : 'layouts.panel')
@section('title', 'Pengaturan Akun')
@section('content')
    @php
        $input =
            'w-full rounded-lg bg-white/10 border border-white/20 px-4 py-3 placeholder-white/50 focus:outline-none focus:border-gold';
        $card = 'bg-black/60 backdrop-blur border border-white/15 rounded-xl p-4 sm:p-5 space-y-4';
    @endphp
    <section class="{{ $user->isPelanggan() ? 'pt-6 sm:pt-10 pb-4 sm:pb-6' : 'mb-4' }}">
        <h1 class="font-serif font-bold text-2xl sm:text-3xl">Pengaturan <span class="text-gold">Akun</span></h1>
        <p class="mt-1 text-sm text-white/70">Ubah nama, nomor HP, dan password Anda.</p>
    </section>

    <div class="grid lg:grid-cols-2 gap-4 sm:gap-6 max-w-4xl">
        <form method="POST" action="{{ route('account.profile') }}" class="{{ $card }}">
            @csrf @method('PUT')
            <h2 class="font-serif text-lg font-semibold">Profil</h2>
            <div>
                <label class="block text-sm font-semibold text-gold mb-1">E-mail</label>
                <input type="email" value="{{ $user->email }}" disabled
                    class="{{ $input }} opacity-60 cursor-not-allowed">
                <p class="mt-1 text-xs text-white/50">E-mail dipakai untuk login dan tidak dapat diubah di sini.</p>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gold mb-1">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="100"
                    autocomplete="name" class="{{ $input }}">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gold mb-1">Nomor HP</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required maxlength="30"
                    autocomplete="tel" class="{{ $input }}">
            </div>
            <button class="w-full sm:w-auto rounded-lg bg-gold px-6 py-3 font-bold text-black hover:opacity-90">Simpan
                Profil</button>
        </form>

        <form method="POST" action="{{ route('account.password') }}" class="{{ $card }}">
            @csrf @method('PUT')
            <h2 class="font-serif text-lg font-semibold">Ganti Password</h2>
            <div>
                <label class="block text-sm font-semibold text-gold mb-1">Password saat ini</label>
                @include('partials.password-input', [
                    'name' => 'current_password',
                    'placeholder' => 'Password saat ini',
                    'autocomplete' => 'current-password',
                ])
            </div>
            <div>
                <label class="block text-sm font-semibold text-gold mb-1">Password baru <span
                        class="font-normal text-white/60">(min. 8 karakter)</span></label>
                @include('partials.password-input', [
                    'name' => 'password',
                    'placeholder' => 'Password baru',
                    'autocomplete' => 'new-password',
                ])
            </div>
            <div>
                <label class="block text-sm font-semibold text-gold mb-1">Ulangi password baru</label>
                @include('partials.password-input', [
                    'name' => 'password_confirmation',
                    'placeholder' => 'Ulangi password baru',
                    'autocomplete' => 'new-password',
                ])
            </div>
            <button class="w-full sm:w-auto rounded-lg bg-gold px-6 py-3 font-bold text-black hover:opacity-90">Ganti
                Password</button>
        </form>
    </div>
@endsection
