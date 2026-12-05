@extends('layouts.app')

@section('title', 'Status Pembayaran & Pesanan - Gaspro Automotive')

@section('content')
@php
    $payStatus = strtolower(trim((string) ($order->payment_status ?? 'pending')));
    $isPaid = $payStatus === 'paid' || in_array($order->status_pesanan, ['Diproses', 'Dikirim', 'Selesai'], true);
    $isExpiredOrFailed = in_array($payStatus, ['expired', 'failed'], true) || in_array($order->status_pesanan, ['Dibatalkan', 'Batal'], true);

    $courierLabel = (!empty($order->courier) && !empty($order->courier_service))
        ? strtoupper($order->courier) . ' - ' . $order->courier_service . (!empty($order->etd) ? ' (' . $order->etd . ')' : '')
        : ($order->kurir_pengiriman ?? 'Ekspedisi');
    $shippingCostVal = (float) (($order->shipping_cost ?? 0) > 0 ? $order->shipping_cost : ($order->biaya_pengiriman ?? 0));
@endphp

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-6">
    <div class="bg-white dark:bg-[#1A1A1A] border border-neutral-200 dark:border-zinc-800 rounded-3xl p-6 sm:p-10 shadow-xl text-center space-y-6">

        <!-- Status Icon -->
        @if ($isPaid)
            <div class="w-20 h-20 mx-auto rounded-3xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-4xl shadow-sm">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 border border-emerald-300 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-xs font-bold uppercase tracking-wider">
                <i class="fa-solid fa-shield-check"></i>
                <span>Pembayaran Berhasil / Lunas</span>
            </div>
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-black text-neutral-900 dark:text-white tracking-tight">
                    Pembayaran Berhasil Dikonfirmasi!
                </h1>
                <p class="text-xs sm:text-sm text-neutral-600 dark:text-zinc-400 max-w-md mx-auto mt-2 leading-relaxed">
                    Pembayaran Anda telah terverifikasi otomatis oleh Midtrans. Pesanan kini berstatus <strong class="text-blue-600 dark:text-blue-400">{{ $order->status_pesanan }}</strong> dan segera kami siapkan untuk pengiriman.
                </p>
            </div>
        @elseif ($isExpiredOrFailed)
            <div class="w-20 h-20 mx-auto rounded-3xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-[#C8102E] flex items-center justify-center text-4xl shadow-sm">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-100 dark:bg-red-950/60 border border-red-300 dark:border-red-800 text-red-800 dark:text-red-300 text-xs font-bold uppercase tracking-wider">
                <span>{{ $payStatus === 'expired' ? 'Pembayaran Kedaluwarsa' : 'Pembayaran Gagal / Dibatalkan' }}</span>
            </div>
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-black text-neutral-900 dark:text-white tracking-tight">
                    Transaksi Belum Terselesaikan
                </h1>
                <p class="text-xs sm:text-sm text-neutral-600 dark:text-zinc-400 max-w-md mx-auto mt-2 leading-relaxed">
                    Pembayaran untuk pesanan ini tidak selesai atau melewati batas waktu. Silakan buat pesanan baru di katalog produk kami.
                </p>
            </div>
        @else
            <div class="w-20 h-20 mx-auto rounded-3xl bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800 text-amber-600 dark:text-amber-400 flex items-center justify-center text-4xl shadow-sm">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-100 dark:bg-amber-950/60 border border-amber-300 dark:border-amber-800 text-amber-800 dark:text-amber-300 text-xs font-bold uppercase tracking-wider">
                <span>Menunggu Pembayaran</span>
            </div>
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-black text-neutral-900 dark:text-white tracking-tight">
                    Menunggu Penyelesaian Pembayaran
                </h1>
                <p class="text-xs sm:text-sm text-neutral-600 dark:text-zinc-400 max-w-md mx-auto mt-2 leading-relaxed">
                    Pesanan sudah tercatat. Selesaikan pembayaran melalui Midtrans sebelum batas waktu berakhir agar pesanan langsung diproses otomatis.
                </p>
            </div>
        @endif

        <!-- Order Number Box -->
        <div class="p-4 rounded-2xl bg-neutral-50 dark:bg-zinc-900 border border-neutral-200 dark:border-zinc-800 max-w-md mx-auto">
            <span class="text-[10px] text-neutral-500 dark:text-zinc-400 uppercase tracking-widest block font-bold">Nomor Pesanan</span>
            <span class="font-mono font-black text-lg sm:text-xl text-[#C8102E] tracking-wider">{{ $order->order_number }}</span>
            @if (!empty($order->midtrans_order_id))
                <span class="block text-[10px] text-neutral-400 dark:text-zinc-500 mt-0.5 font-mono">Ref Midtrans: {{ $order->midtrans_order_id }}</span>
            @endif
        </div>

        <!-- Order Details Summary -->
        <div class="max-w-lg mx-auto text-left rounded-2xl bg-neutral-50 dark:bg-zinc-900/70 border border-neutral-200 dark:border-zinc-800 p-5 text-xs space-y-3">
            <div class="flex justify-between gap-4 border-b border-neutral-200 dark:border-zinc-800 pb-2">
                <span class="text-neutral-500 dark:text-zinc-400">Waktu Pemesanan</span>
                <span class="text-neutral-900 dark:text-white font-semibold text-right">{{ $order->date_label }}</span>
            </div>
            <div class="flex justify-between gap-4 border-b border-neutral-200 dark:border-zinc-800 pb-2">
                <span class="text-neutral-500 dark:text-zinc-400">Status &amp; Metode Pembayaran</span>
                <span class="text-neutral-900 dark:text-white font-bold text-right">
                    {{ $isPaid ? 'Lunas' : ($isExpiredOrFailed ? 'Kedaluwarsa / Gagal' : 'Menunggu Pembayaran') }}
                    &bull; {{ $order->payment_type_label }}
                </span>
            </div>
            @if (!empty($order->paid_at_label))
                <div class="flex justify-between gap-4 border-b border-neutral-200 dark:border-zinc-800 pb-2">
                    <span class="text-neutral-500 dark:text-zinc-400">Waktu Terbayar</span>
                    <span class="text-emerald-700 dark:text-emerald-400 font-semibold text-right">{{ $order->paid_at_label }}</span>
                </div>
            @endif
            <div class="flex justify-between gap-4 border-b border-neutral-200 dark:border-zinc-800 pb-2">
                <span class="text-neutral-500 dark:text-zinc-400">Kurir Pengiriman</span>
                <span class="text-neutral-900 dark:text-white font-semibold text-right">
                    {{ $courierLabel }} (Rp {{ number_format($shippingCostVal, 0, ',', '.') }})
                </span>
            </div>
            <div class="border-b border-neutral-200 dark:border-zinc-800 pb-2 space-y-1">
                <span class="text-neutral-500 dark:text-zinc-400 block">Penerima &amp; Tujuan</span>
                <span class="text-neutral-900 dark:text-white font-semibold block">{{ $customer->nama }} ({{ $customer->no_telp ?: '-' }})</span>
                @if (!empty($order->destination_label))
                    <span class="text-neutral-600 dark:text-zinc-300 block font-medium">{{ $order->destination_label }}</span>
                @endif
                <span class="text-neutral-500 dark:text-zinc-400 block">{{ $order->alamat_pengiriman }}</span>
            </div>

            @if (isset($items) && count($items) > 0)
                <div class="border-b border-neutral-200 dark:border-zinc-800 pb-2 space-y-1.5">
                    <span class="text-neutral-500 dark:text-zinc-400 block">Produk Dipesan</span>
                    @foreach ($items as $item)
                        <div class="flex justify-between gap-2 text-neutral-800 dark:text-zinc-200">
                            <span>{{ $item->nama_produk }} (x{{ $item->qty }})</span>
                            <span class="font-semibold shrink-0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="flex justify-between items-center pt-1 text-sm">
                <span class="text-neutral-800 dark:text-white font-bold">Total Tagihan</span>
                <span class="font-heading font-black text-[#C8102E] text-lg">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Pending Payment Quick Actions -->
        @if (!$isPaid && !$isExpiredOrFailed && !empty($order->snap_token))
            <div class="max-w-lg mx-auto flex flex-col sm:flex-row gap-3">
                <button type="button"
                        onclick="window.GasproMidtrans.openSnap('{{ $order->snap_token }}', { midtransOrderId: '{{ $order->midtrans_order_id }}', orderId: {{ $order->id_order }}, successUrl: '{{ route('checkout.success', ['order_id' => $order->id_order]) }}', pendingUrl: '{{ route('checkout.success', ['order_id' => $order->id_order]) }}', closeUrl: '{{ route('user.profile') }}' })"
                        class="flex-1 py-3.5 px-5 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-red-900/25 flex items-center justify-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Bayar Sekarang</span>
                </button>
                <button type="button"
                        onclick="handleSuccessPageSync(this, '{{ $order->midtrans_order_id }}', {{ $order->id_order }})"
                        class="flex-1 py-3.5 px-5 rounded-xl border border-neutral-300 dark:border-zinc-700 hover:border-neutral-400 text-neutral-800 dark:text-zinc-200 font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-rotate"></i>
                    <span>Cek Status Pembayaran</span>
                </button>
            </div>
        @endif

        <!-- Navigation Actions -->
        <div class="max-w-lg mx-auto flex flex-col sm:flex-row gap-3 pt-2">
            <a href="{{ route('user.profile') }}"
               class="flex-1 py-3.5 px-6 rounded-xl bg-[#C8102E] hover:bg-[#9B0B22] text-white font-heading font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-red-900/20 flex items-center justify-center gap-2">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Lihat Riwayat Pesanan</span>
            </a>

            <a href="{{ route('products.index') }}"
               class="flex-1 py-3.5 px-6 rounded-xl border border-neutral-300 dark:border-zinc-700 hover:bg-neutral-100 dark:hover:bg-zinc-800 text-neutral-800 dark:text-white font-heading font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>Belanja Lagi</span>
            </a>
        </div>

        <!-- CS Contact -->
        <div class="pt-2 text-xs text-neutral-500 dark:text-zinc-400">
            Butuh bantuan terkait pesanan ini?
            <a href="https://wa.me/6287713624328" target="_blank" rel="noopener noreferrer" class="text-[#C8102E] font-bold hover:underline">
                WhatsApp Admin Gaspro (087713624328)
            </a>
        </div>
    </div>
</div>

@if (!$isPaid && !$isExpiredOrFailed && !empty($order->snap_token))
    <x-midtrans-snap-scripts />
    @push('scripts')
    <script>
        async function handleSuccessPageSync(btn, midtransOrderId, orderId) {
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Memeriksa...</span>';
            }
            const res = await window.GasproMidtrans.syncStatus(midtransOrderId, orderId);
            if (res && res.success) {
                window.showGasproToast(res.pending_selection
                    ? 'Pembayaran belum diselesaikan.'
                    : 'Status pembayaran diperbarui: ' + (res.payment_status === 'paid' ? 'Lunas' : res.status_pesanan));
                setTimeout(() => window.location.reload(), 600);
            } else {
                window.showGasproToast((res && res.message) || 'Gagal mengecek status pembayaran.');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-rotate"></i> <span>Cek Status Pembayaran</span>';
                }
            }
        }
    </script>
    @endpush
@endif
@endsection
