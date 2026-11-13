@extends('layouts.admin')

@section('title', 'Data Pelanggan - Admin Gaspro')
@section('header_title', 'Manajemen Data Akun & Pelanggan')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900 font-heading">Daftar Akun Pelanggan Gaspro</h2>
            <p class="text-xs text-neutral-500 mt-0.5">Informasi akun pengguna terdaftar, riwayat belanja, dan status loyalitas member</p>
        </div>
    </div>

    <!-- Customers Table Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-neutral-100 flex items-center justify-between bg-neutral-50/50">
            <div class="text-xs font-bold text-neutral-600">
                Total: <span class="text-[#C8102E] font-black">{{ count($customers) }}</span> Pelanggan Terdaftar
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-neutral-700">
                <thead class="bg-neutral-50 text-neutral-500 uppercase tracking-wider border-b border-neutral-200 font-bold">
                    <tr>
                        <th class="py-3.5 px-6">Pelanggan</th>
                        <th class="py-3.5 px-6">Kontak (Email / No. HP)</th>
                        <th class="py-3.5 px-6">Alamat Domisili</th>
                        <th class="py-3.5 px-6">Tingkat Member</th>
                        <th class="py-3.5 px-6">Total Order</th>
                        <th class="py-3.5 px-6">Total Belanja</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($customers as $c)
                        <tr class="hover:bg-neutral-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#111111] text-white flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($c['name'], 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-neutral-900 text-sm">{{ $c['name'] }}</div>
                                        <div class="text-[10px] text-neutral-400">Bergabung: {{ $c['joined_date'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-neutral-900">{{ $c['email'] }}</div>
                                <div class="text-[11px] text-neutral-500">{{ $c['phone'] }}</div>
                            </td>
                            <td class="py-4 px-6 text-neutral-600 max-w-[200px] truncate">
                                {{ $c['address'] }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                    {{ $c['tier'] }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-bold text-neutral-800">
                                {{ $c['orders_count'] }} Transaksi
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-black text-sm text-[#C8102E]">
                                    Rp {{ number_format($c['total_spend'], 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-neutral-400">Belum ada pelanggan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
