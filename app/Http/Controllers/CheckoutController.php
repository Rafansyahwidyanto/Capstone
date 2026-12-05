<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\MidtransService;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(protected MidtransService $midtrans)
    {
    }
    /**
     * Hitung ringkasan harga checkout secara real-time dari database MySQL
     */
    public function calculate(Request $request)
    {
        $items = $request->input('items', []);
        $courierCost = max(0, (float) $request->input('shipping_cost', 0));

        if (empty($items)) {
            return response()->json([
                'success' => true,
                'subtotal' => 0,
                'shipping_cost' => 0,
                'grand_total' => 0,
                'total_weight' => 0,
                'items' => [],
            ]);
        }

        // Kumpulkan ID Produk
        $productIds = [];
        foreach ($items as $item) {
            $id = $item['id_produk'] ?? $item['id'] ?? null;
            if ($id) {
                $productIds[] = $id;
            }
        }
        $productIds = array_unique(array_filter($productIds));

        $hasBeratCol = Schema::hasColumn('products', 'berat');
        $hasWeightCol = Schema::hasColumn('products', 'weight');

        // Ambil produk langsung dari tabel products di MySQL
        $products = Product::whereIn('id_produk', $productIds)->get()->keyBy('id_produk');

        $subtotal = 0;
        $totalWeight = 0;
        $calculatedItems = [];

        foreach ($items as $item) {
            $id = $item['id_produk'] ?? $item['id'] ?? null;
            $qty = max(1, (int) ($item['qty'] ?? 1));

            if ($id && isset($products[$id])) {
                $product = $products[$id];
                $unitPrice = (float) $product->harga;
                $itemSubtotal = $unitPrice * $qty;
                $subtotal += $itemSubtotal;

                $rawWeight = 0;
                if ($hasBeratCol && isset($product->berat) && (int) $product->berat > 0) {
                    $rawWeight = (int) $product->berat;
                } elseif ($hasWeightCol && isset($product->weight) && (int) $product->weight > 0) {
                    $rawWeight = (int) $product->weight;
                }
                $unitWeight = $rawWeight > 0 ? $rawWeight : 500;
                $totalWeight += $unitWeight * $qty;

                $calculatedItems[] = [
                    'id_produk' => $product->id_produk,
                    'nama_produk' => $product->nama_produk,
                    'harga' => $unitPrice,
                    'qty' => $qty,
                    'weight' => $unitWeight,
                    'subtotal' => $itemSubtotal,
                    'gambar' => $product->gambar,
                    'image' => $product->image,
                ];
            }
        }

        $grandTotal = $subtotal > 0 ? ($subtotal + $courierCost) : 0;

        return response()->json([
            'success' => true,
            'subtotal' => $subtotal,
            'shipping_cost' => $courierCost,
            'grand_total' => $grandTotal,
            'total_weight' => $totalWeight,
            'items' => $calculatedItems,
        ]);
    }

    /**
     * Proses submit checkout / pembuatan order dengan validasi ongkos kirim RajaOngkir
     * serta pembuatan sesi transaksi Midtrans Snap otomatis.
     */
    public function process(Request $request)
    {
        $customerId = session('customer_id');

        if (!$customerId) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan masuk ke akun Anda terlebih dahulu untuk menyelesaikan pesanan.'
            ], 401);
        }

        $customer = Customer::where('id_customer', $customerId)->first();
        if (!$customer) {
            session()->forget('customer_id');
            return response()->json([
                'success' => false,
                'message' => 'Data akun pelanggan tidak ditemukan. Silakan login kembali.'
            ], 404);
        }

        // Ambil data items (bisa berupa array atau JSON string dari FormData)
        $items = $request->input('items', []);
        if (is_string($items)) {
            $items = json_decode($items, true) ?? [];
        }

        if (empty($items)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang belanja kosong.'
            ], 422);
        }

        // Gunakan input alamat aktual dari form Checkout (mendukung field `shipping_address` atau `alamat`)
        $validationData = $request->all();
        $validationData['shipping_address'] = trim((string) ($request->input('shipping_address') ?? $request->input('alamat') ?? ''));

        // Validasi data alamat aktual & pengiriman RajaOngkir
        $validator = Validator::make($validationData, [
            'shipping_address' => 'required|string|max:1000',
            'destination_id' => 'required|string|max:50',
            'destination_label' => 'required|string|max:255',
            'courier' => 'required|string|max:50',
            'courier_service' => 'required|string|max:120',
            'shipping_cost' => 'required|numeric|min:0',
            'etd' => 'nullable|string|max:80',
            'save_as_default_address' => 'nullable',
        ], [
            'shipping_address.required' => 'Detail alamat lengkap penerima wajib diisi.',
            'shipping_address.max' => 'Detail alamat pengiriman maksimal 1000 karakter.',
            'destination_id.required' => 'Kota / Kecamatan tujuan pengiriman wajib dipilih terlebih dahulu.',
            'destination_label.required' => 'Kota / Kecamatan tujuan pengiriman wajib dipilih terlebih dahulu.',
            'courier.required' => 'Kurir ekspedisi wajib dipilih terlebih dahulu.',
            'courier_service.required' => 'Layanan pengiriman ekspedisi wajib dipilih terlebih dahulu.',
            'shipping_cost.required' => 'Tarif ongkos kirim belum dihitung atau dipilih.',
            'shipping_cost.numeric' => 'Format ongkos kirim tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        // Kumpulkan ID Produk
        $productIds = [];
        foreach ($items as $item) {
            $id = $item['id_produk'] ?? $item['id'] ?? null;
            if ($id) {
                $productIds[] = $id;
            }
        }

        // Ambil harga asli langsung dari MySQL products table
        $products = Product::whereIn('id_produk', array_unique($productIds))->get()->keyBy('id_produk');

        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan di database.'
            ], 422);
        }

        $destinationId = trim((string) $request->input('destination_id'));
        $destinationLabel = trim((string) $request->input('destination_label'));
        $courierCode = strtoupper(trim((string) $request->input('courier')));
        $courierService = trim((string) $request->input('courier_service'));
        $shippingCost = (float) $request->input('shipping_cost');
        $etd = trim((string) $request->input('etd', ''));
        $shippingAddress = $validationData['shipping_address'];
        $saveAsDefaultAddress = filter_var($request->input('save_as_default_address', false), FILTER_VALIDATE_BOOLEAN);

        // Format ringkas kurir untuk kompatibilitas kolom lama `kurir_pengiriman`
        $courierDisplay = trim($courierCode . ' - ' . $courierService . ($etd !== '' ? " ({$etd})" : ''));

        $hasBeratCol = Schema::hasColumn('products', 'berat');
        $hasWeightCol = Schema::hasColumn('products', 'weight');

        $subtotal = 0;
        $totalWeight = 0;
        $orderItemsData = [];
        $midtransItems = [];

        foreach ($items as $item) {
            $id = $item['id_produk'] ?? $item['id'] ?? null;
            $qty = max(1, (int) ($item['qty'] ?? 1));

            if ($id && isset($products[$id])) {
                $product = $products[$id];
                $unitPrice = (float) $product->harga; // HARGA ASLI DARI DATABASE
                $itemSubtotal = $unitPrice * $qty;
                $subtotal += $itemSubtotal;

                $rawWeight = 0;
                if ($hasBeratCol && isset($product->berat) && (int) $product->berat > 0) {
                    $rawWeight = (int) $product->berat;
                } elseif ($hasWeightCol && isset($product->weight) && (int) $product->weight > 0) {
                    $rawWeight = (int) $product->weight;
                }
                $unitWeight = $rawWeight > 0 ? $rawWeight : 500;
                $totalWeight += $unitWeight * $qty;

                $orderItemsData[] = [
                    'id_produk' => $product->id_produk,
                    'qty' => $qty,
                    'harga_satuan' => $unitPrice,
                    'subtotal' => $itemSubtotal,
                ];

                $midtransItems[] = [
                    'id_produk' => $product->id_produk,
                    'nama_produk' => $product->nama_produk,
                    'qty' => $qty,
                    'harga_satuan' => $unitPrice,
                ];
            }
        }

        if (empty($orderItemsData)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada produk valid pada keranjang belanja Anda.'
            ], 422);
        }

        $totalWeight = max(100, $totalWeight);
        $grandTotal = $subtotal + $shippingCost;

        try {
            $result = DB::transaction(function () use (
                $customer,
                $customerId,
                $shippingAddress,
                $destinationId,
                $destinationLabel,
                $courierDisplay,
                $courierCode,
                $courierService,
                $etd,
                $totalWeight,
                $shippingCost,
                $grandTotal,
                $orderItemsData,
                $midtransItems,
                $saveAsDefaultAddress
            ) {
                $now = Carbon::now();

                $id = DB::table('orders')->insertGetId([
                    'id_customer' => $customerId,
                    'tgl_order' => $now,
                    'alamat_pengiriman' => $shippingAddress,
                    'destination_id' => $destinationId,
                    'destination_label' => $destinationLabel,
                    'kurir_pengiriman' => $courierDisplay,
                    'courier' => $courierCode,
                    'courier_service' => $courierService,
                    'etd' => $etd !== '' ? $etd : null,
                    'shipping_weight' => $totalWeight,
                    'biaya_pengiriman' => $shippingCost,
                    'shipping_cost' => $shippingCost,
                    'no_resi' => null,
                    'total_harga' => $grandTotal,
                    'grand_total' => $grandTotal,
                    'payment_proof' => null,
                    'bukti_pembayaran' => null,
                    'nominal_transfer' => $grandTotal,
                    'catatan_penolakan' => null,
                    'tgl_bayar' => null,
                    'status_pesanan' => 'Menunggu Pembayaran',
                    'payment_status' => 'pending',
                    'payment_type' => null,
                    'paid_at' => null,
                ]);

                $orderNumber = '#GSP-' . $now->format('Ymd') . '-' . str_pad((string) $id, 3, '0', STR_PAD_LEFT);

                foreach ($orderItemsData as $od) {
                    DB::table('order_details')->insert([
                        'id_order' => $id,
                        'id_produk' => $od['id_produk'],
                        'qty' => $od['qty'],
                        'harga_satuan' => $od['harga_satuan'],
                        'subtotal' => $od['subtotal'],
                    ]);
                }

                // Catat juga ke tabel payments dengan metode Midtrans Snap
                DB::table('payments')->insert([
                    'id_order' => $id,
                    'id_admin' => null,
                    'metode_pembayaran' => 'Midtrans Snap',
                    'jumlah_bayar' => $grandTotal,
                    'bukti_pembayaran' => null,
                    'status_pembayaran' => 'Menunggu Pembayaran',
                    'catatan_verifikasi' => null,
                    'tgl_upload' => $now,
                    'tgl_verifikasi' => null,
                ]);

                // Jika opsi simpan alamat default dicentang, perbarui profil pelanggan
                if ($saveAsDefaultAddress) {
                    Customer::where('id_customer', $customerId)->update([
                        'alamat' => $shippingAddress,
                        'destination_id' => $destinationId,
                        'destination_label' => $destinationLabel,
                    ]);
                }

                $orderForSnap = (object) [
                    'id_order' => $id,
                    'order_number' => $orderNumber,
                    'alamat_pengiriman' => $shippingAddress,
                    'destination_label' => $destinationLabel,
                    'kurir_pengiriman' => $courierDisplay,
                    'courier' => $courierCode,
                    'courier_service' => $courierService,
                    'shipping_cost' => $shippingCost,
                    'grand_total' => $grandTotal,
                ];

                $snap = $this->midtrans->createSnapTransaction($orderForSnap, $midtransItems, $customer);
                if (!$snap['success']) {
                    throw new RuntimeException($snap['message'] ?? 'Gagal membuat sesi pembayaran Midtrans.');
                }

                DB::table('orders')
                    ->where('id_order', $id)
                    ->update([
                        'midtrans_order_id' => $snap['midtrans_order_id'],
                        'snap_token' => $snap['snap_token'],
                    ]);

                // Bersihkan keranjang belanja customer di database MySQL setelah order & snap token siap
                $userCart = DB::table('carts')->where('id_customer', $customerId)->first();
                if ($userCart) {
                    DB::table('cart_items')->where('id_cart', $userCart->id_cart)->delete();
                }

                return [
                    'order_id' => $id,
                    'order_number' => $orderNumber,
                    'midtrans_order_id' => $snap['midtrans_order_id'],
                    'snap_token' => $snap['snap_token'],
                    'redirect_url' => $snap['redirect_url'] ?? null,
                ];
            });
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran melalui Midtrans.',
            'order_id' => $result['order_id'],
            'order_number' => $result['order_number'],
            'midtrans_order_id' => $result['midtrans_order_id'],
            'snap_token' => $result['snap_token'],
            'redirect_url' => $result['redirect_url'],
            'grand_total' => $grandTotal,
            'default_address_updated' => $saveAsDefaultAddress,
            'redirect' => route('checkout.success', ['order_id' => $result['order_id']]),
        ]);
    }

    /**
     * Halaman status sukses / ringkasan pembayaran setelah transaksi Midtrans Snap.
     */
    public function success(Request $request)
    {
        $customerId = session('customer_id');
        if (!$customerId) {
            return redirect()
                ->route('auth.login')
                ->with('error', 'Silakan masuk ke akun Anda terlebih dahulu.');
        }

        $customer = Customer::where('id_customer', $customerId)->first();
        if (!$customer) {
            session()->forget('customer_id');
            return redirect()->route('auth.login');
        }

        $orderId = $request->query('order_id');

        $orderQuery = DB::table('orders')->where('id_customer', $customerId);
        if (!empty($orderId)) {
            $orderQuery->where('id_order', (int) $orderId);
        } else {
            $orderQuery->orderByDesc('tgl_order');
        }

        $order = $orderQuery->first();
        if (!$order) {
            return redirect()
                ->route('user.profile')
                ->with('error', 'Data pesanan tidak ditemukan.');
        }

        $date = Carbon::parse($order->tgl_order);
        $order->order_number = '#GSP-' . $date->format('Ymd') . '-' . str_pad((string) $order->id_order, 3, '0', STR_PAD_LEFT);
        $order->date_label = $date->format('d M Y, H:i') . ' WIB';
        $order->payment_type_label = Order::formatPaymentType($order->payment_type ?? null);
        $order->paid_at_label = !empty($order->paid_at)
            ? Carbon::parse($order->paid_at)->format('d M Y, H:i') . ' WIB'
            : null;
        $order->grand_total = $order->grand_total ?? $order->total_harga;

        $items = DB::table('order_details as od')
            ->join('products as p', 'p.id_produk', '=', 'od.id_produk')
            ->where('od.id_order', $order->id_order)
            ->select('od.*', 'p.nama_produk', 'p.ukuran', 'p.image', 'p.gambar')
            ->get();

        return view('checkout.success', compact('order', 'customer', 'items'));
    }
}
