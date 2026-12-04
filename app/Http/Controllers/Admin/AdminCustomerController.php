<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

class AdminCustomerController extends Controller
{
    /**
     * Menampilkan daftar pelanggan langsung dari tabel customers di MySQL.
     * Serta menghitung total pesanan dan total belanja dari tabel orders.
     */
    public function index()
    {
        $hasCreatedAt = Schema::hasColumn('customers', 'created_at');

        $selectColumns = [
            'c.id_customer',
            'c.nama',
            'c.email',
            'c.no_telp',
            'c.alamat',
            DB::raw('COALESCE(os.orders_count, 0) as orders_count'),
            DB::raw('COALESCE(os.total_spend, 0) as total_spend')
        ];

        if ($hasCreatedAt) {
            $selectColumns[] = 'c.created_at';
        }

        $query = DB::table('customers as c')
            ->leftJoin(DB::raw('(
                SELECT id_customer,
                       COUNT(id_order) as orders_count,
                       COALESCE(SUM(grand_total), 0) as total_spend
                FROM orders
                WHERE status_pesanan NOT IN (\'Dibatalkan\')
                GROUP BY id_customer
            ) as os'), 'os.id_customer', '=', 'c.id_customer')
            ->select($selectColumns);

        if ($hasCreatedAt) {
            $query->orderByDesc('c.created_at');
        } else {
            $query->orderByDesc('c.id_customer');
        }

        $customers = $query->get()->map(function ($c) use ($hasCreatedAt) {
            // Tentukan tier berdasarkan total spend
            $tier = 'Bronze';
            if ($c->total_spend >= 5000000) {
                $tier = 'Platinum';
            } elseif ($c->total_spend >= 2000000) {
                $tier = 'Gold';
            } elseif ($c->total_spend >= 500000) {
                $tier = 'Silver';
            }

            $joinedDate = ($hasCreatedAt && !empty($c->created_at))
                ? Carbon::parse($c->created_at)->format('d M Y')
                : 'ID #' . str_pad($c->id_customer, 4, '0', STR_PAD_LEFT);

            return [
                'id'           => $c->id_customer,
                'name'         => $c->nama ?? 'Pelanggan Gaspro',
                'email'        => $c->email ?? '-',
                'phone'        => $c->no_telp ?? '-',
                'address'      => $c->alamat ?? '-',
                'joined_date'  => $joinedDate,
                'orders_count' => (int) $c->orders_count,
                'total_spend'  => (float) $c->total_spend,
                'tier'         => $tier,
            ];
        });

        return view('admin.customers.index', compact('customers'));
    }
}
