@extends('layouts.admin')

@section('title', 'Pesanan Masuk & Pembayaran Midtrans - Admin Gaspro')
@section('header_title', 'Manajemen Pesanan & Status Pengiriman')

@section('content')
<div class="space-y-6">

    <!-- Header & Filter Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900 font-heading">Daftar Seluruh Pesanan Pelanggan</h2>
            <p class="text-xs text-neutral-500 mt-0.5">Pembayaran terverifikasi otomatis oleh Midtrans. Kemas dan perbarui status pengiriman pesanan yang sudah lunas.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border {{ empty($statusFilter) ? 'bg-[#C8102E] text-white border-[#C8102E]' : 'bg-white text-neutral-700 border-neutral-300 hover:border-neutral-400' }}">
                Semua ({{ $totalCount }})
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'Menunggu Pembayaran']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border {{ $statusFilter === 'Menunggu Pembayaran' ? 'bg-amber-500 text-white border-amber-500' : 'bg-white text-amber-700 border-amber-300 hover:border-amber-400' }}">
                Menunggu Bayar ({{ $pendingCount }})
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'Diproses']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border {{ $statusFilter === 'Diproses' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-blue-700 border-blue-300 hover:border-blue-400' }}">
                Diproses ({{ $processedCount }})
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'Dikirim']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border {{ $statusFilter === 'Dikirim' ? 'bg-purple-600 text-white border-purple-600' : 'bg-white text-purple-700 border-purple-300 hover:border-purple-400' }}">
                Dikirim ({{ $shippedCount }})
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'Selesai']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border {{ $statusFilter === 'Selesai' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-emerald-700 border-emerald-300 hover:border-emerald-400' }}">
                Selesai ({{ $completedCount }})
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-[#C8102E] text-sm"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <!-- Orders Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 bg-slate-50">
            <div class="text-xs font-bold text-slate-700">
                Total Transaksi: <span class="text-[#C8102E] font-black">{{ count($orders) }}</span> Pesanan Ditampilkan
            </div>
            <span class="text-[11px] text-slate-500 font-medium">Klik "Detail" untuk melihat alamat lengkap pengiriman &amp; daftar item produk</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-800">
                <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider border-b border-slate-200 font-bold">
                    <tr>
                        <th class="py-3.5 px-5">No. Pesanan &amp; Waktu</th>
                        <th class="py-3.5 px-5">Pelanggan</th>
                        <th class="py-3.5 px-5">Ringkasan Produk</th>
                        <th class="py-3.5 px-5">Kurir &amp; Ongkir</th>
                        <th class="py-3.5 px-5">Total Tagihan</th>
                        <th class="py-3.5 px-5">Pembayaran (Midtrans)</th>
                        <th class="py-3.5 px-5">Status Pesanan</th>
                        <th class="py-3.5 px-5 text-center">Detail &amp; Kelola Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        @php
                            $status = $order['status'];
                            $badgeClass = match($status) {
                                'Menunggu Pembayaran',
                                'Menunggu Verifikasi',
                                'Menunggu Verifikasi QRIS Manual' => 'bg-amber-100 text-amber-900 border-amber-300',
                                'Diproses' => 'bg-blue-100 text-blue-900 border-blue-300',
                                'Dikirim' => 'bg-purple-100 text-purple-900 border-purple-300',
                                'Selesai' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
                                'Dibatalkan' => 'bg-red-100 text-red-900 border-red-300',
                                default => 'bg-slate-100 text-slate-800 border-slate-300'
                            };

                            $payStatus = strtolower(trim((string) ($order['payment_status'] ?? 'pending')));
                            $isPaid = $payStatus === 'paid';
                            $isExpired = $payStatus === 'expired';
                            $isFailed = $payStatus === 'failed';

                            $payBadgeClass = match(true) {
                                $isPaid => 'bg-emerald-50 text-emerald-800 border-emerald-300',
                                $isExpired => 'bg-slate-100 text-slate-700 border-slate-300',
                                $isFailed => 'bg-red-50 text-red-800 border-red-300',
                                default => 'bg-amber-50 text-amber-800 border-amber-300',
                            };

                            $payText = match(true) {
                                $isPaid => 'Lunas via Midtrans ' . ($order['payment_type_label'] ?? ''),
                                $isExpired => 'Kedaluwarsa',
                                $isFailed => 'Gagal / Dibatalkan',
                                default => 'Menunggu Pembayaran',
                            };

                            $rowNote = trim((string) ($order['rejection_note'] ?? ''));
                            $rowCancelled = in_array(strtolower(trim((string) $status)), ['dibatalkan', 'batal'], true);
                        @endphp
                        <tr class="bg-white even:bg-slate-50/60 hover:bg-slate-100 transition">
                            <td class="py-4 px-5 font-bold text-slate-900">
                                <div>{{ $order['order_number'] }}</div>
                                <div class="text-[10px] text-slate-500 font-normal mt-0.5">{{ $order['date'] }}</div>
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-bold text-slate-900">{{ $order['customer_name'] }}</div>
                                <div class="text-[10px] text-slate-500">{{ $order['customer_phone'] }}</div>
                            </td>
                            <td class="py-4 px-5 text-slate-700 max-w-[200px]">
                                <span class="line-clamp-2" title="{{ $order['items_summary'] }}">
                                    {{ $order['items_summary'] }}
                                </span>
                            </td>
                            <td class="py-4 px-5">
                                @if (!empty($order['courier_code']) && !empty($order['courier_service']))
                                    <div class="font-bold text-slate-900 uppercase">
                                        {{ $order['courier_code'] }} &bull; {{ $order['courier_service'] }}
                                    </div>
                                    @if (!empty($order['etd']))
                                        <div class="text-[10px] text-emerald-700 font-medium">Est. {{ $order['etd'] }}</div>
                                    @endif
                                @else
                                    <div class="font-bold text-slate-900 uppercase">{{ $order['courier'] }}</div>
                                @endif
                                <div class="text-[11px] font-semibold text-[#C8102E] mt-0.5">
                                    Rp {{ number_format($order['shipping_cost'], 0, ',', '.') }}
                                </div>
                                @if (!empty($order['destination_label']))
                                    <div class="text-[10px] text-slate-500 max-w-[160px] truncate" title="{{ $order['destination_label'] }}">
                                        {{ $order['destination_label'] }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-5">
                                <span class="font-black text-sm text-[#C8102E]">
                                    Rp {{ number_format($order['total_amount'], 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $payBadgeClass }}">
                                    <i class="fa-solid {{ $isPaid ? 'fa-circle-check' : ($isExpired || $isFailed ? 'fa-circle-xmark' : 'fa-clock') }}"></i>
                                    <span>{{ trim($payText) }}</span>
                                </span>
                                @if ($isPaid && !empty($order['paid_at_label']))
                                    <div class="text-[10px] text-slate-500 mt-1">{{ $order['paid_at_label'] }}</div>
                                @endif
                                @if (!empty($order['midtrans_order_id']))
                                    <div class="text-[10px] text-slate-400 font-mono truncate max-w-[140px]" title="{{ $order['midtrans_order_id'] }}">
                                        {{ $order['midtrans_order_id'] }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeClass }} inline-block">
                                    {{ $status }}
                                </span>
                                @if ($rowNote !== '' && ($rowCancelled || $rowNote !== 'Bukti transfer QRIS tidak valid atau dana belum masuk ke rekening Gaspro.'))
                                    <div class="text-[10px] {{ $rowCancelled ? 'text-red-600' : 'text-blue-700' }} mt-1 max-w-[150px] truncate" title="{{ $rowNote }}">
                                        {{ $rowCancelled ? 'Alasan:' : 'Catatan:' }} {{ $rowNote }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-center space-y-2">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button"
                                            onclick='openOrderDetailModal(@json($order))'
                                            class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition inline-flex items-center gap-1 cursor-pointer"
                                            title="Lihat Rincian Pengiriman">
                                        <i class="fa-solid fa-eye text-[#C8102E]"></i>
                                        <span>Detail</span>
                                    </button>
                                </div>
                                <form action="{{ route('admin.orders.updateStatus', $order['id']) }}" method="POST" class="flex items-center justify-center gap-1.5">
                                    @csrf
                                    <select name="status" class="text-xs bg-slate-50 border border-slate-300 rounded-lg px-2 py-1 outline-none focus:border-[#C8102E]">
                                        <option value="Menunggu Pembayaran" {{ in_array($order['status'], ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Menunggu Verifikasi QRIS Manual'], true) ? 'selected' : '' }}>Menunggu Bayar</option>
                                        <option value="Diproses" {{ $order['status'] === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="Dikirim" {{ $order['status'] === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="Selesai" {{ $order['status'] === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="Dibatalkan" {{ $order['status'] === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 bg-slate-900 hover:bg-[#C8102E] text-white rounded-lg text-xs font-bold transition cursor-pointer" title="Simpan Status">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-inbox text-3xl mb-2 block"></i>
                                Belum ada data pesanan pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL DETAIL PESANAN (Read-Only Info Pengiriman & Midtrans) -->
<div id="order-detail-modal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-neutral-200 shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">

        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between bg-neutral-50 shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-red-50 text-[#C8102E] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <div>
                    <h3 class="font-bold text-base text-neutral-900 font-heading flex items-center gap-2">
                        <span>Detail Pesanan</span>
                        <span id="modal-order-number" class="text-[#C8102E] font-black">#GSP</span>
                    </h3>
                    <p id="modal-payment-badge-text" class="text-xs text-neutral-500">-</p>
                </div>
            </div>
            <button type="button" onclick="closeOrderDetailModal()" class="w-8 h-8 rounded-full bg-neutral-200/60 hover:bg-neutral-300 text-neutral-600 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 space-y-4">
            <div class="p-4 rounded-xl bg-neutral-50 border border-neutral-200 space-y-2">
                <div class="text-xs font-bold uppercase tracking-wider text-neutral-500">Data Pelanggan &amp; Pengiriman</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-neutral-400">Nama Penerima:</span>
                        <div id="modal-customer-name" class="font-bold text-neutral-900">-</div>
                    </div>
                    <div>
                        <span class="text-neutral-400">Kontak HP / Email:</span>
                        <div id="modal-customer-contact" class="font-semibold text-neutral-800">-</div>
                    </div>
                </div>
                <div class="text-xs pt-1 border-t border-neutral-200/60 space-y-1">
                    <span class="text-neutral-400">Alamat Tujuan:</span>
                    <div id="modal-customer-destination" class="hidden font-bold text-slate-800 text-[11px]"></div>
                    <div id="modal-customer-address" class="text-neutral-700 text-[11px] leading-relaxed">-</div>
                </div>
            </div>

            <div class="space-y-2">
                <div class="text-xs font-bold uppercase tracking-wider text-neutral-500">Rincian Produk Dipesan</div>
                <div class="rounded-xl border border-neutral-200 overflow-hidden">
                    <div id="modal-items-list" class="divide-y divide-neutral-100 max-h-56 overflow-y-auto text-xs"></div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-red-50/40 border border-red-100 space-y-2 text-xs">
                <div class="flex justify-between text-neutral-600">
                    <span>Subtotal Barang:</span>
                    <span id="modal-subtotal" class="font-semibold text-neutral-900">-</span>
                </div>
                <div class="flex justify-between text-neutral-600">
                    <span id="modal-courier-label">Biaya Ongkos Kirim:</span>
                    <span id="modal-shipping-cost" class="font-semibold text-neutral-900">-</span>
                </div>
                <div class="pt-2 border-t border-red-200/80 flex items-center justify-between">
                    <span class="font-bold text-neutral-800 text-sm">Total Tagihan (Database):</span>
                    <span id="modal-grand-total" class="text-xl font-black text-[#C8102E] font-heading">Rp 0</span>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-neutral-100 bg-neutral-50 flex justify-end shrink-0">
            <button type="button" onclick="closeOrderDetailModal()" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-bold transition cursor-pointer">
                Tutup
            </button>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function openOrderDetailModal(order) {
        document.getElementById('modal-order-number').textContent = order.order_number;

        const payMap = {
            paid: `Lunas via Midtrans (${order.payment_type_label || 'Midtrans'})`,
            expired: 'Kedaluwarsa',
            failed: 'Gagal / Dibatalkan',
            pending: 'Menunggu Pembayaran Midtrans',
        };
        const payLabel = payMap[order.payment_status] || 'Menunggu Pembayaran';
        const refText = order.midtrans_order_id ? ` • Ref: ${order.midtrans_order_id}` : '';
        document.getElementById('modal-payment-badge-text').textContent = payLabel + refText;

        document.getElementById('modal-customer-name').textContent = order.customer_name;
        document.getElementById('modal-customer-contact').textContent = (order.customer_phone || '-') + ' • ' + (order.customer_email || '-');
        document.getElementById('modal-customer-address').textContent = order.customer_address;

        const destEl = document.getElementById('modal-customer-destination');
        if (order.destination_label) {
            destEl.textContent = order.destination_label;
            destEl.classList.remove('hidden');
        } else {
            destEl.classList.add('hidden');
        }

        const subtotal = (order.items || []).reduce((sum, it) => sum + (it.subtotal || 0), 0);
        document.getElementById('modal-subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');

        const courierText = (order.courier_code && order.courier_service)
            ? `${order.courier_code} - ${order.courier_service}${order.etd ? ' (' + order.etd + ')' : ''}`
            : (order.courier || 'Kurir');
        document.getElementById('modal-courier-label').textContent = 'Biaya Ongkir (' + courierText + '):';

        const shippingCostVal = (order.shipping_cost !== undefined && order.shipping_cost !== null) ? Number(order.shipping_cost) : 0;
        document.getElementById('modal-shipping-cost').textContent = 'Rp ' + shippingCostVal.toLocaleString('id-ID');
        document.getElementById('modal-grand-total').textContent = 'Rp ' + (order.grand_total || order.total_amount).toLocaleString('id-ID');

        const listEl = document.getElementById('modal-items-list');
        if (order.items && order.items.length) {
            listEl.innerHTML = order.items.map(it => `
                <div class="flex items-center justify-between p-2.5 hover:bg-neutral-50 transition">
                    <div class="flex items-center gap-2.5">
                        <img src="${it.image_url}" alt="${it.name}" class="w-9 h-9 object-contain rounded bg-white border border-neutral-200 p-0.5 shrink-0">
                        <div>
                            <div class="font-bold text-neutral-900">${it.name}</div>
                            <div class="text-[10px] text-neutral-400">${it.qty} unit × Rp ${it.unit_price.toLocaleString('id-ID')}</div>
                        </div>
                    </div>
                    <div class="font-bold text-neutral-900">
                        Rp ${it.subtotal.toLocaleString('id-ID')}
                    </div>
                </div>
            `).join('');
        } else {
            listEl.innerHTML = `<div class="p-4 text-center text-neutral-400 text-xs">${order.items_summary}</div>`;
        }

        document.getElementById('order-detail-modal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeOrderDetailModal() {
        document.getElementById('order-detail-modal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
</script>
@endpush
@endsection
