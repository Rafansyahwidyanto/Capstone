<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Product;

class AdminOrderController extends Controller
{
    private const DEFAULT_REJECTION_REASON = 'Bukti transfer QRIS tidak valid atau dana belum masuk ke rekening Gaspro.';

    private const PENDING_STATUSES = [
        'Menunggu Pembayaran',
        'Menunggu Verifikasi',
        'Menunggu Verifikasi QRIS Manual',
    ];

    private const STOCK_DEDUCTED_STATUSES = [
        'Diproses',
        'Dikirim',
        'Selesai',
    ];
    /**
     * Menampilkan daftar pesanan pelanggan dari database MySQL.
     */
    public function index(Request $request)
    {
        $statusFilter = $request->input('status');

        $query = DB::table('orders as o')
            ->leftJoin('customers as c', 'c.id_customer', '=', 'o.id_customer')
            ->leftJoin('payments as pay', 'pay.id_order', '=', 'o.id_order')
            ->select(
                'o.*',
                'c.nama as customer_name',
                'c.email as customer_email',
                'c.no_telp as customer_phone',
                'c.alamat as customer_address',
                'pay.status_pembayaran',
                'pay.catatan_verifikasi as payment_note'
            );

        if (!empty($statusFilter)) {
            $query->where('o.status_pesanan', $statusFilter);
        }

        $rawOrders = $query->orderByDesc('o.tgl_order')->get();

        // Kumpulkan ID order untuk eager load order_details
        $orderIds = $rawOrders->pluck('id_order')->toArray();

        $orderDetails = DB::table('order_details as od')
            ->join('products as p', 'p.id_produk', '=', 'od.id_produk')
            ->whereIn('od.id_order', $orderIds)
            ->select('od.*', 'p.nama_produk', 'p.gambar', 'p.image', 'p.ukuran')
            ->get()
            ->groupBy('id_order');

        $orders = $rawOrders->map(function ($order) use ($orderDetails) {
            $date = Carbon::parse($order->tgl_order);
            $payDate = $order->tgl_bayar ? Carbon::parse($order->tgl_bayar) : $date;

            $items = $orderDetails->get($order->id_order, collect());

            $summary = $items->map(function ($it) {
                return $it->nama_produk . ' (x' . $it->qty . ')';
            })->implode(', ');

            // Path bukti bayar dengan fallback
            $rawProof = $order->payment_proof ?: ($order->bukti_pembayaran ?: 'payment_proofs/sample-qris-receipt.svg');
            $cleanProofPath = ltrim(str_replace('storage/', '', $rawProof), '/');
            $proofUrl = asset('storage/' . $cleanProofPath);

            $orderNumber = '#GSP-' . $date->format('Ymd') . '-' . str_pad($order->id_order, 3, '0', STR_PAD_LEFT);
            $grandTotal = (float) ($order->grand_total ?? $order->total_harga);

            return [
                'id' => $order->id_order,
                'id_order' => $order->id_order,
                'order_number' => $orderNumber,
                'date' => $date->format('d M Y, H:i'),
                'payment_time' => $payDate->format('d M Y, H:i') . ' WIB',
                'customer_name' => $order->customer_name ?? 'Pelanggan Gaspro',
                'customer_email' => $order->customer_email ?? '-',
                'customer_phone' => $order->customer_phone ?? '-',
                'customer_address' => $order->alamat_pengiriman ?: ($order->customer_address ?: '-'),
                'destination_label' => $order->destination_label ?? null,
                'courier' => $order->kurir_pengiriman,
                'courier_code' => $order->courier ?? null,
                'courier_service' => $order->courier_service ?? null,
                'etd' => $order->etd ?? null,
                'shipping_weight' => $order->shipping_weight ?? null,
                'shipping_cost' => (float) (($order->shipping_cost ?? 0) > 0 ? $order->shipping_cost : $order->biaya_pengiriman),
                'total_amount' => $grandTotal,
                'grand_total' => $grandTotal,
                'nominal_transfer' => (float) ($order->nominal_transfer ?: $grandTotal),
                'status' => $order->status_pesanan,
                'status_pesanan' => $order->status_pesanan,
                'status_pembayaran' => $order->status_pembayaran ?? 'Menunggu Verifikasi',
                'payment_proof' => $cleanProofPath,
                'payment_proof_url' => $proofUrl,
                'rejection_note' => $order->catatan_penolakan,
                'no_resi' => $order->no_resi,
                'items_summary' => $summary ?: 'Detail pesanan belum tersedia',
                'items' => $items->map(function ($it) {
                    $rawImg = $it->image ?: ($it->gambar ?: 'products/01_Carburator-Cleaner.jpg');
                    return [
                        'id_produk' => $it->id_produk,
                        'name' => $it->nama_produk,
                        'qty' => $it->qty,
                        'unit_price' => (float) $it->harga_satuan,
                        'subtotal' => (float) $it->subtotal,
                        'image_url' => asset('storage/' . ltrim(str_replace('storage/', '', $rawImg), '/')),
                    ];
                })->toArray(),
            ];
        });

        // Hitung count status untuk badge tab filter
        $totalCount = DB::table('orders')->count();
        $pendingCount = DB::table('orders')->whereIn('status_pesanan', ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Menunggu Verifikasi QRIS Manual'])->count();
        $processedCount = DB::table('orders')->where('status_pesanan', 'Diproses')->count();
        $shippedCount = DB::table('orders')->where('status_pesanan', 'Dikirim')->count();
        $completedCount = DB::table('orders')->where('status_pesanan', 'Selesai')->count();
        $cancelledCount = DB::table('orders')->where('status_pesanan', 'Dibatalkan')->count();

        return view('admin.orders.index', compact(
            'orders',
            'statusFilter',
            'totalCount',
            'pendingCount',
            'processedCount',
            'shippedCount',
            'completedCount',
            'cancelledCount'
        ));
    }

    /**
     * Cek apakah nama status merupakan status pembatalan.
     */
    protected function isCancelledStatus(?string $status): bool
    {
        return in_array(strtolower(trim((string) $status)), ['dibatalkan', 'batal'], true);
    }

    /**
     * Sesuaikan stok produk saat transisi antara status non-potong dan status terproses/terkirim/selesai.
     */
    protected function syncOrderInventoryOnStatusChange(int|string $orderId, string $prevStatus, string $newStatus): void
    {
        $wasDeducted = in_array($prevStatus, self::STOCK_DEDUCTED_STATUSES, true);
        $shouldDeduct = in_array($newStatus, self::STOCK_DEDUCTED_STATUSES, true);

        if ($wasDeducted === $shouldDeduct) {
            return;
        }

        $details = DB::table('order_details')->where('id_order', $orderId)->get();
        foreach ($details as $item) {
            if ($shouldDeduct) {
                Product::where('id_produk', $item->id_produk)->decrement('stok', $item->qty);
            } else {
                Product::where('id_produk', $item->id_produk)->increment('stok', $item->qty);
            }
        }
    }

    /**
     * Tentukan nilai kolom catatan untuk status non-batal:
     * hapus (null) catatan pembatalan lama kecuali admin sengaja mengisi catatan khusus baru.
     */
    protected function resolveNonCancellationNote(Request $request): ?string
    {
        $note = trim((string) $request->input('catatan_penolakan', ''));

        if ($note === '' || $note === self::DEFAULT_REJECTION_REASON) {
            return null;
        }

        return $note;
    }

    /**
     * Verifikasi Pembayaran (Terima / Setujui):
     * Ubah status pesanan menjadi 'Diproses', bersihkan catatan penolakan, kurangi stok produk di MySQL.
     */
    public function verify(Request $request, $id)
    {
        $order = DB::table('orders')->where('id_order', $id)->first();
        if (!$order) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $note = $this->resolveNonCancellationNote($request);

        DB::transaction(function () use ($order, $id, $note) {
            $prevStatus = (string) $order->status_pesanan;

            // Update status di orders & kosongkan catatan penolakan pembatalan
            DB::table('orders')->where('id_order', $id)->update([
                'status_pesanan' => 'Diproses',
                'catatan_penolakan' => $note,
            ]);

            // Sinkronkan status pembayaran & catatan verifikasi di tabel payments
            DB::table('payments')->where('id_order', $id)->update([
                'status_pembayaran' => 'Terverifikasi',
                'catatan_verifikasi' => $note,
                'tgl_verifikasi' => Carbon::now(),
            ]);

            $this->syncOrderInventoryOnStatusChange($id, $prevStatus, 'Diproses');
        });

        return redirect()->route('admin.orders.index')->with('success', "Pesanan #GSP-" . str_pad($id, 3, '0', STR_PAD_LEFT) . " berhasil diverifikasi! Stok produk telah disesuaikan dan status diubah ke 'Diproses'.");
    }

    /**
     * Tolak Pembayaran:
     * Ubah status menjadi 'Dibatalkan', simpan alasan penolakan, kembalikan stok jika perlu.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_penolakan' => 'nullable|string|max:500',
        ]);

        $order = DB::table('orders')->where('id_order', $id)->first();
        if (!$order) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $submittedReason = trim((string) $request->input('catatan_penolakan', ''));
        $reason = $submittedReason !== '' ? $submittedReason : self::DEFAULT_REJECTION_REASON;

        DB::transaction(function () use ($order, $id, $reason) {
            $prevStatus = (string) $order->status_pesanan;

            // Update status di orders
            DB::table('orders')->where('id_order', $id)->update([
                'status_pesanan' => 'Dibatalkan',
                'catatan_penolakan' => $reason,
            ]);

            // Update status di payments
            DB::table('payments')->where('id_order', $id)->update([
                'status_pembayaran' => 'Ditolak',
                'catatan_verifikasi' => $reason,
                'tgl_verifikasi' => Carbon::now(),
            ]);

            $this->syncOrderInventoryOnStatusChange($id, $prevStatus, 'Dibatalkan');
        });

        return redirect()->route('admin.orders.index')->with('success', "Pembayaran pesanan #GSP-" . str_pad($id, 3, '0', STR_PAD_LEFT) . " telah ditolak. Alasan penolakan tersimpan dan tampil di riwayat akun pelanggan.");
    }

    /**
     * Memperbarui status pesanan secara umum (Diproses, Dikirim, Selesai, Menunggu Verifikasi, Dibatalkan)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:80',
            'no_resi' => 'nullable|string|max:120',
            'catatan_penolakan' => 'nullable|string|max:500',
        ]);

        $order = DB::table('orders')->where('id_order', $id)->first();
        if (!$order) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $newStatus = trim((string) $request->input('status'));
        $noResi = $request->input('no_resi', $order->no_resi);

        // Jika status yang dipilih adalah pembatalan ('Dibatalkan' / 'Batal')
        if ($this->isCancelledStatus($newStatus)) {
            return $this->reject($request, $id);
        }

        // Jika status diubah menjadi 'Diproses' dari status menunggu verifikasi atau yang sempat dibatalkan
        if ($newStatus === 'Diproses' && (
            in_array($order->status_pesanan, self::PENDING_STATUSES, true) ||
            $this->isCancelledStatus($order->status_pesanan)
        )) {
            return $this->verify($request, $id);
        }

        // Untuk seluruh status non-batal, bersihkan catatan penolakan pembatalan lama secara otomatis
        $note = $this->resolveNonCancellationNote($request);

        DB::transaction(function () use ($order, $id, $newStatus, $noResi, $note) {
            $prevStatus = (string) $order->status_pesanan;

            $updateData = [
                'status_pesanan' => $newStatus,
                'catatan_penolakan' => $note,
            ];
            if ($noResi) {
                $updateData['no_resi'] = $noResi;
            }

            DB::table('orders')->where('id_order', $id)->update($updateData);

            // Sinkronkan status pembayaran & catatan verifikasi di tabel payments agar konsisten
            $isPendingTarget = in_array($newStatus, self::PENDING_STATUSES, true);
            DB::table('payments')->where('id_order', $id)->update([
                'status_pembayaran' => $isPendingTarget ? 'Menunggu Verifikasi' : 'Terverifikasi',
                'catatan_verifikasi' => $note,
                'tgl_verifikasi' => $isPendingTarget ? null : Carbon::now(),
            ]);

            $this->syncOrderInventoryOnStatusChange($id, $prevStatus, $newStatus);
        });

        return redirect()->route('admin.orders.index')->with('success', "Status pesanan berhasil diperbarui menjadi {$newStatus}!");
    }
}
