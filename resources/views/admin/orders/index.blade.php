@extends('layouts.admin')

@section('title', 'Pesanan Masuk & Verifikasi - Admin Gaspro')
@section('header_title', 'Manajemen Pesanan & Verifikasi Pembayaran')

@section('content')
<div class="space-y-6">

    <!-- Header & Filter Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900 font-heading">Daftar Seluruh Pesanan Pelanggan</h2>
            <p class="text-xs text-neutral-500 mt-0.5">Verifikasi bukti transfer QRIS manual, periksa rincian pesanan, dan perbarui status pengiriman</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border {{ empty($statusFilter) ? 'bg-[#C8102E] text-white border-[#C8102E]' : 'bg-white text-neutral-700 border-neutral-300 hover:border-neutral-400' }}">
                Semua ({{ $totalCount }})
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'Menunggu Verifikasi QRIS Manual']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border {{ $statusFilter === 'Menunggu Verifikasi QRIS Manual' ? 'bg-amber-500 text-white border-amber-500' : 'bg-white text-amber-700 border-amber-300 hover:border-amber-400' }}">
                Perlu Verifikasi ({{ $pendingCount }})
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'Diproses']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border {{ $statusFilter === 'Diproses' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-blue-700 border-blue-300 hover:border-blue-400' }}">
                Diproses ({{ $processedCount }})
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
            <span class="text-[11px] text-slate-500 font-medium">Klik "Lihat Bukti" untuk memeriksa foto transfer QRIS dan data tagihan pembanding</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-800">
                <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider border-b border-slate-200 font-bold">
                    <tr>
                        <th class="py-3.5 px-6">No. Pesanan & Waktu</th>
                        <th class="py-3.5 px-6">Pelanggan</th>
                        <th class="py-3.5 px-6">Ringkasan Produk</th>
                        <th class="py-3.5 px-6">Kurir & Ongkir</th>
                        <th class="py-3.5 px-6">Total Tagihan</th>
                        <th class="py-3.5 px-6">Status Pesanan</th>
                        <th class="py-3.5 px-6 text-center">Bukti Bayar</th>
                        <th class="py-3.5 px-6 text-center">Kelola Status</th>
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
                            $isPending = in_array($status, ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Menunggu Verifikasi QRIS Manual']);
                        @endphp
                        <tr class="bg-white even:bg-slate-50/60 hover:bg-slate-100 transition {{ $isPending ? 'bg-amber-50/20' : '' }}">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                <div>{{ $order['order_number'] }}</div>
                                <div class="text-[10px] text-slate-500 font-normal mt-0.5">{{ $order['date'] }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">{{ $order['customer_name'] }}</div>
                                <div class="text-[10px] text-slate-500">{{ $order['customer_phone'] }}</div>
                            </td>
                            <td class="py-4 px-6 text-slate-700 max-w-[220px]">
                                <span class="line-clamp-2" title="{{ $order['items_summary'] }}">
                                    {{ $order['items_summary'] }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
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
                                    <div class="text-[10px] text-slate-500 max-w-[180px] truncate" title="{{ $order['destination_label'] }}">
                                        {{ $order['destination_label'] }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-black text-sm text-[#C8102E]">
                                    Rp {{ number_format($order['total_amount'], 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeClass }} inline-block">
                                    {{ $status }}
                                </span>
                                @php
                                    $rowNote = trim((string) ($order['rejection_note'] ?? ''));
                                    $rowCancelled = in_array(strtolower(trim((string) $status)), ['dibatalkan', 'batal'], true);
                                @endphp
                                @if ($rowNote !== '' && ($rowCancelled || $rowNote !== 'Bukti transfer QRIS tidak valid atau dana belum masuk ke rekening Gaspro.'))
                                    <div class="text-[10px] {{ $rowCancelled ? 'text-red-600' : 'text-blue-700' }} mt-1 max-w-[150px] truncate" title="{{ $rowNote }}">
                                        {{ $rowCancelled ? 'Alasan:' : 'Catatan:' }} {{ $rowNote }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <!-- Tombol Buka Modal Bukti Pembayaran -->
                                <button type="button"
                                        onclick="openProofModal({{ json_encode($order) }})"
                                        class="px-3 py-1.5 rounded-lg border text-xs font-bold transition flex items-center justify-center gap-1.5 mx-auto {{ $isPending ? 'bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100 shadow-sm' : 'bg-white text-slate-700 border-slate-300 hover:border-slate-400' }}">
                                    <i class="fa-solid fa-receipt text-[#C8102E]"></i>
                                    <span>Lihat Bukti</span>
                                </button>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <form action="{{ route('admin.orders.updateStatus', $order['id']) }}" method="POST" class="flex items-center justify-center gap-1.5">
                                    @csrf
                                    <select name="status" class="text-xs bg-slate-50 border border-slate-300 rounded-lg px-2 py-1 outline-none focus:border-[#C8102E]">
                                        <option value="Menunggu Verifikasi QRIS Manual" {{ $order['status'] === 'Menunggu Verifikasi QRIS Manual' ? 'selected' : '' }}>Menunggu Verifikasi</option>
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

<!-- MODAL PREVIEW BUKTI PEMBAYARAN & VERIFIKASI (Ukuran Penuh & Data Pembanding) -->
<div id="proof-modal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-neutral-200 shadow-2xl w-full max-w-4xl max-h-[92vh] flex flex-col overflow-hidden animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between bg-neutral-50/80 shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-red-50 text-[#C8102E] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <div>
                    <h3 class="font-bold text-base text-neutral-900 font-heading flex items-center gap-2">
                        <span>Pengecekan Bukti Pembayaran QRIS</span>
                        <span id="modal-order-number" class="text-[#C8102E] font-black">#GSP-20261115-001</span>
                    </h3>
                    <p class="text-xs text-neutral-500">Periksa kecocokan nominal transfer pelanggan dengan total tagihan resmi di database</p>
                </div>
            </div>
            <button type="button" onclick="closeProofModal()" class="w-8 h-8 rounded-full bg-neutral-200/60 hover:bg-neutral-300 text-neutral-600 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Modal Body (2 Columns Grid) -->
        <div class="flex-1 overflow-y-auto p-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Left Column: Gambar Bukti Bayar Penuh & Zoom -->
            <div class="lg:col-span-5 flex flex-col space-y-3">
                <div class="text-xs font-bold text-neutral-700 uppercase tracking-wider flex items-center justify-between">
                    <span>Foto / Struk Transfer</span>
                    <a id="modal-proof-newtab" href="#" target="_blank" class="text-[11px] text-[#C8102E] hover:underline font-bold flex items-center gap-1">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Gambar Penuh
                    </a>
                </div>

                <!-- Image Frame Container with Object Contain -->
                <div class="bg-neutral-900 rounded-xl border border-neutral-800 p-2 flex items-center justify-center min-h-[360px] max-h-[460px] overflow-hidden relative group">
                    <img id="modal-proof-image" src="" alt="Bukti Pembayaran" class="max-w-full max-h-[440px] w-auto h-auto object-contain rounded transition group-hover:scale-105 duration-200">
                </div>

                <div class="p-3 rounded-xl bg-neutral-50 border border-neutral-200 text-xs space-y-1">
                    <div class="flex justify-between text-neutral-600">
                        <span>Waktu Pembayaran:</span>
                        <strong id="modal-payment-time" class="text-neutral-900">-</strong>
                    </div>
                    <div class="flex justify-between text-neutral-600">
                        <span>Metode Pembayaran:</span>
                        <span class="font-bold text-neutral-900">QRIS Gaspro Manual</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Data Pembanding Lengkap -->
            <div class="lg:col-span-7 flex flex-col justify-between space-y-4">
                
                <div class="space-y-4">
                    <!-- Customer Information Card -->
                    <div class="p-4 rounded-xl bg-neutral-50 border border-neutral-200 space-y-2">
                        <div class="text-xs font-bold uppercase tracking-wider text-neutral-500">Data Pelanggan & Pengiriman</div>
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

                    <!-- Items Detail Table -->
                    <div class="space-y-2">
                        <div class="text-xs font-bold uppercase tracking-wider text-neutral-500">Rincian Produk Dipesan</div>
                        <div class="rounded-xl border border-neutral-200 overflow-hidden">
                            <div id="modal-items-list" class="divide-y divide-neutral-100 max-h-48 overflow-y-auto text-xs">
                                <!-- Populated by JS -->
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Summary Comparison Card -->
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

                    <!-- Input Alasan Penolakan (Hidden by default, shown when rejecting) -->
                    <div id="reject-reason-box" class="hidden p-3 rounded-xl bg-red-50 border border-red-200 space-y-2">
                        <label for="rejection-note-input" class="text-xs font-bold text-red-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>Tuliskan Alasan Penolakan Pembayaran:</span>
                        </label>
                        <textarea id="rejection-note-input" rows="2" class="w-full p-2.5 rounded-lg border border-red-300 text-xs outline-none focus:ring-1 focus:ring-[#C8102E]" placeholder="Contoh: Bukti transfer tidak terbaca / nominal yang ditransfer kurang / nama pengirim tidak sesuai."></textarea>
                    </div>

                </div>

            </div>

        </div>

        <!-- Modal Footer Actions (Verifikasi Terima / Tolak) -->
        <div class="px-6 py-4 border-t border-neutral-100 bg-neutral-50/80 flex flex-wrap items-center justify-between gap-3 shrink-0">
            <button type="button" onclick="closeProofModal()" class="px-4 py-2.5 rounded-xl border border-neutral-300 text-neutral-700 text-xs font-semibold hover:bg-neutral-100 transition">
                Tutup
            </button>

            <div class="flex items-center gap-3">
                <!-- Tombol Tolak Pembayaran -->
                <form id="reject-form" method="POST" action="" class="inline-block">
                    @csrf
                    <input type="hidden" name="catatan_penolakan" id="form-rejection-note">
                    <button type="button" id="btn-toggle-reject" onclick="handleRejectClick()" class="px-4 py-2.5 rounded-xl bg-neutral-200 hover:bg-red-600 hover:text-white text-neutral-800 text-xs font-bold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-xmark"></i>
                        <span>Tolak Pembayaran</span>
                    </button>
                </form>

                <!-- Tombol Terima / Verifikasi Pembayaran -->
                <form id="verify-form" method="POST" action="" class="inline-block">
                    @csrf
                    <button type="submit" id="btn-confirm-verify" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                        <i class="fa-solid fa-check"></i>
                        <span>Terima & Verifikasi Pembayaran</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    let activeModalOrder = null;
    let isRejectMode = false;

    function openProofModal(order) {
        activeModalOrder = order;
        isRejectMode = false;

        document.getElementById('modal-order-number').textContent = order.order_number;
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
        document.getElementById('modal-payment-time').textContent = order.payment_time;

        // Image source
        const imgEl = document.getElementById('modal-proof-image');
        const newTabEl = document.getElementById('modal-proof-newtab');
        imgEl.src = order.payment_proof_url;
        newTabEl.href = order.payment_proof_url;

        // Pricing
        const subtotal = (order.items || []).reduce((sum, it) => sum + (it.subtotal || 0), 0);
        document.getElementById('modal-subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        const courierText = (order.courier_code && order.courier_service)
            ? `${order.courier_code} - ${order.courier_service}${order.etd ? ' (' + order.etd + ')' : ''}`
            : (order.courier || 'Kurir');
        document.getElementById('modal-courier-label').textContent = 'Biaya Ongkir (' + courierText + '):';
        const shippingCostVal = (order.shipping_cost !== undefined && order.shipping_cost !== null) ? Number(order.shipping_cost) : 0;
        document.getElementById('modal-shipping-cost').textContent = 'Rp ' + shippingCostVal.toLocaleString('id-ID');
        document.getElementById('modal-grand-total').textContent = 'Rp ' + (order.grand_total || order.total_amount).toLocaleString('id-ID');

        // Items list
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

        // Action URLs
        document.getElementById('verify-form').action = `/admin/orders/${order.id}/verify`;
        document.getElementById('reject-form').action = `/admin/orders/${order.id}/reject`;

        // Reset rejection box
        document.getElementById('reject-reason-box').classList.add('hidden');
        document.getElementById('rejection-note-input').value = order.rejection_note || '';

        // Show modal
        document.getElementById('proof-modal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeProofModal() {
        document.getElementById('proof-modal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function handleRejectClick() {
        const box = document.getElementById('reject-reason-box');
        const input = document.getElementById('rejection-note-input');
        const hiddenInput = document.getElementById('form-rejection-note');
        const form = document.getElementById('reject-form');

        if (!isRejectMode) {
            box.classList.remove('hidden');
            input.focus();
            isRejectMode = true;
            document.getElementById('btn-toggle-reject').innerHTML = '<i class="fa-solid fa-check"></i> <span>Konfirmasi Tolak</span>';
            document.getElementById('btn-toggle-reject').className = 'px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm';
            return;
        }

        hiddenInput.value = input.value || 'Bukti transfer QRIS tidak valid atau dana belum masuk.';
        form.submit();
    }
</script>
@endpush
@endsection
