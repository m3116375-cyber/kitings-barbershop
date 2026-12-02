
@props([
    'name',
    'placeholder' => 'Masukkan password',
    'autocomplete' => 'current-password',
])

<div class="relative">
    <input
        type="password"
        name="{{ $name }}"
        id="{{ $name }}"
        placeholder="{{ $placeholder }}"
        autocomplete="{{ $autocomplete }}"
        required
        class="w-full rounded-lg bg-white/10 border border-white/20 px-4 py-3 pr-12 text-white placeholder-white/50 focus:outline-none focus:border-gold"
    >

    <button
        type="button"
        onclick="const input = document.getElementById('{{ $name }}'); input.type = input.type === 'password' ? 'text' : 'password';"
        class="absolute right-3 top-1/2 -translate-y-1/2 text-white/60 hover:text-gold"
        aria-label="Tampilkan atau sembunyikan password"
    >
        <i data-lucide="eye" class="w-5 h-5"></i>
    </button>
</div>
