@extends('layouts.panel')
@section('title', 'Laporan')
@section('content')
    <div class="no-print flex flex-wrap items-center justify-between gap-3 mb-4">
        <h1 class="text-xl sm:text-2xl font-bold">Laporan</h1>
        <div class="flex flex-wrap gap-2 w-full sm:w-auto">
            <a href="{{ route('owner.reports.export', request()->query()) }}"
                class="flex-1 sm:flex-none text-center px-4 py-2.5 rounded border border-brand text-brand text-sm font-semibold hover:bg-brand-soft">Ekspor
                Excel (CSV)</a>
            <button onclick="window.print()"
                class="flex-1 sm:flex-none px-4 py-2.5 rounded border border-brand text-brand text-sm font-semibold hover:bg-brand-soft">Cetak
                / Simpan PDF</button>
        </div>
    </div>

    <form method="GET"
        class="no-print bg-white rounded-lg border border-stone-200 p-4 mb-4 grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3 items-end text-sm">
        <div><label class="block text-xs font-semibold mb-1">Dari</label><input type="date" name="from"
                value="{{ $f['from'] }}" class="w-full border border-stone-300 rounded px-2 py-2"></div>
        <div><label class="block text-xs font-semibold mb-1">Sampai</label><input type="date" name="to"
                value="{{ $f['to'] }}" class="w-full border border-stone-300 rounded px-2 py-2"></div>
        <div>
            <label class="block text-xs font-semibold mb-1">Layanan</label>
            <select name="service_id" class="w-full border border-stone-300 rounded px-2 py-2">
                <option value="">Semua</option>
                @foreach ($services as $s)
                    <option value="{{ $s->id }}" @selected($f['service_id'] === $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Status bayar</label>
            <select name="payment_status" class="w-full border border-stone-300 rounded px-2 py-2">
                <option value="">Semua</option>
                @foreach ($paymentStatuses as $k => [$label])
                    <option value="{{ $k }}" @selected($f['payment_status'] === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Metode</label>
            <select name="method" class="w-full border border-stone-300 rounded px-2 py-2">
                <option value="">Semua</option>
                @foreach ($methods as $k => $label)
                    <option value="{{ $k }}" @selected($f['method'] === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button
            class="col-span-2 sm:col-span-3 xl:col-span-1 px-4 py-2.5 rounded bg-brand text-white font-semibold">Terapkan</button>
    </form>

    <div class="mb-2 text-sm text-stone-600">
        <div class="font-bold text-base">Laporan Booking &amp; Pendapatan &mdash; Kiting's Barbershop</div>
        Periode {{ tgl($f['from']) }} &ndash; {{ tgl($f['to']) }}
    </div>
    <div class="grid grid-cols-1 min-[420px]:grid-cols-2 gap-3 sm:gap-4 mb-4 max-w-xl">
        <div class="bg-white rounded-lg border border-stone-200 p-3">
            <div class="text-xs text-stone-500">Total Booking (tidak dibatalkan)</div>
            <div class="text-xl font-bold text-brand">{{ $summary['count'] }}</div>
        </div>
        <div class="bg-white rounded-lg border border-stone-200 p-3">
            <div class="text-xs text-stone-500">Pendapatan (lunas)</div>
            <div class="text-xl font-bold text-brand">{{ rupiah($summary['revenue']) }}</div>
        </div>
    </div>

    <div class="rtable-wrap bg-white rounded-lg border border-stone-200 overflow-x-auto">
        <table class="rtable w-full text-sm">
            <thead class="bg-brand-soft text-left">
                <tr>
                    <th class="p-3">Kode</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Layanan</th>
                    <th class="p-3">Produk</th>
                    <th class="p-3">Metode</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Bayar</th>
                    <th class="p-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                    <tr class="border-t border-stone-100 align-top">
                        <td class="p-3 font-semibold whitespace-nowrap" data-label="Kode">{{ $b->code }}</td>
                        <td class="p-3 whitespace-nowrap" data-label="Tanggal">
                            <div class="rt-v">{{ tgl($b->slot->date) }}<br class="hidden md:inline"> <span
                                    class="text-stone-500">{{ jam($b->slot->start_time) }}</span></div>
                        </td>
                        <td class="p-3" data-label="Pelanggan">{{ $b->user->name }}</td>
                        <td class="p-3" data-label="Layanan">
                            {{ $b->bookingServices->pluck('service.name')->implode(', ') }}</td>
                        <td class="p-3" data-label="Produk">
                            {{ $b->bookingProducts->map(fn($p) => $p->product->name . ' x' . $p->qty)->implode(', ') ?: '-' }}
                        </td>
                        <td class="p-3" data-label="Metode">
                            {{ $b->payment->method === 'midtrans' ? 'Online' : ($b->payment->method === 'cod' ? 'COD' : '-') }}
                        </td>
                        <td class="p-3" data-label="Status">{{ $b->status_label }}</td>
                        <td class="p-3" data-label="Bayar">{{ $b->payment->status_label }}</td>
                        <td class="p-3 text-right font-semibold whitespace-nowrap" data-label="Total">
                            {{ rupiah($b->total) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="p-6 text-center text-stone-500">Tidak ada data pada periode/filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="no-print mt-4">{{ $bookings->links() }}</div>
@endsection
