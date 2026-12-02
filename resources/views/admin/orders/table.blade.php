<table class="rtable w-full text-sm">
    <thead class="bg-brand-soft text-left">
        <tr>
            <th class="p-3">Kode</th>
            <th class="p-3">Pelanggan</th>
            <th class="p-3">Slot</th>
            <th class="p-3">Status</th>
            <th class="p-3">Pembayaran</th>
            <th class="p-3 text-right">Total</th>
            <th class="p-3"></th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $o)
            <tr class="border-t border-stone-100">
                <td class="p-3 font-semibold whitespace-nowrap" data-label="Kode">{{ $o->code }}</td>
                <td class="p-3" data-label="Pelanggan">{{ $o->user->name }}</td>
                <td class="p-3" data-label="Slot">
                    <div class="rt-v">{{ tgl($o->slot->date) }} <span
                            class="text-stone-500">{{ jam($o->slot->start_time) }}</span></div>
                </td>
                <td class="p-3" data-label="Status"><span
                        class="px-2 py-0.5 rounded text-xs font-semibold {{ $o->status_class }}">{{ $o->status_label }}</span>
                </td>
                <td class="p-3" data-label="Pembayaran">
                    <div class="rt-v">
                        <span
                            class="px-2 py-0.5 rounded text-xs font-semibold {{ $o->payment->status_class }}">{{ $o->payment->status_label }}</span>
                        <span
                            class="text-xs text-stone-500 ml-1">{{ $o->payment->method === 'midtrans' ? 'Online' : ($o->payment->method === 'cod' ? 'COD' : '-') }}</span>
                    </div>
                </td>
                <td class="p-3 text-right font-semibold whitespace-nowrap" data-label="Total">{{ rupiah($o->total) }}
                </td>
                <td class="p-3 text-right rt-actions"><a href="{{ route('admin.orders.show', $o) }}"
                        class="text-brand font-semibold">Kelola</a></td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="p-6 text-center text-stone-500">Belum ada pesanan.</td>
            </tr>
        @endforelse
    </tbody>
</table>
