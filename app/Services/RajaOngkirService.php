<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class RajaOngkirService
{
    protected string $apiKey;
    protected string $baseUrl;
    protected string $originPostalCode;

    public function __construct()
    {
        $this->apiKey = (string) config('services.rajaongkir.key', '');
        $this->baseUrl = rtrim((string) config('services.rajaongkir.base_url', 'https://rajaongkir.komerce.id/api/v1'), '/');
        $this->originPostalCode = (string) config('services.rajaongkir.origin_postal_code', '15157');
    }

    /**
     * Siapkan Laravel Http client dengan header API key RajaOngkir,
     * timeout 15 detik, dan bypass SSL verification saat environment local (XAMPP Windows).
     */
    protected function client(): PendingRequest
    {
        $request = Http::withHeaders([
            'key' => $this->apiKey,
            'Accept' => 'application/json',
        ])->timeout(15);

        if (app()->environment('local')) {
            $request = $request->withoutVerifying();
        }

        return $request;
    }

    /**
     * Cari destinasi domestik (kecamatan/kota/kode pos) melalui endpoint RajaOngkir Komerce.
     *
     * @return array<int, array<string, mixed>>
     */
    public function searchDestination(string $keyword, int $limit = 15, int $offset = 0): array
    {
        $keyword = trim($keyword);
        if ($keyword === '' || $this->apiKey === '') {
            return [];
        }

        try {
            $response = $this->client()->get($this->baseUrl . '/destination/domestic-destination', [
                'search' => $keyword,
                'limit' => $limit,
                'offset' => $offset,
            ]);

            if (!$response->successful()) {
                Log::warning('RajaOngkir searchDestination HTTP error', [
                    'status' => $response->status(),
                    'keyword' => $keyword,
                    'body' => $response->body(),
                ]);
                return [];
            }

            $json = $response->json();
            $rows = $json['data'] ?? [];

            if (!is_array($rows)) {
                return [];
            }

            return array_values(array_filter(array_map(function ($row) {
                if (!is_array($row) || empty($row['id'])) {
                    return null;
                }

                $subdistrict = $row['subdistrict_name'] ?? '';
                $district = $row['district_name'] ?? '';
                $city = $row['city_name'] ?? '';
                $province = $row['province_name'] ?? '';
                $zip = (string) ($row['zip_code'] ?? '');

                $label = $row['label'] ?? trim(implode(', ', array_filter([
                    $subdistrict,
                    $district,
                    $city,
                    $province,
                    $zip,
                ])));

                return [
                    'id' => $row['id'],
                    'label' => $label,
                    'subdistrict_name' => $subdistrict,
                    'district_name' => $district,
                    'city_name' => $city,
                    'province_name' => $province,
                    'zip_code' => $zip,
                ];
            }, $rows)));
        } catch (Throwable $e) {
            Log::error('RajaOngkir searchDestination exception: ' . $e->getMessage(), [
                'keyword' => $keyword,
            ]);
            return [];
        }
    }

    /**
     * Ambil ID destinasi asal toko berdasarkan kode pos 15157 (Karang Tengah, Kota Tangerang)
     * dan simpan permanen di cache agar hemat kuota API.
     */
    public function getOriginId(): int|string|null
    {
        $postalCode = $this->originPostalCode ?: '15157';
        $cacheKey = 'rajaongkir_origin_' . $postalCode;

        // Untuk 15157, kunci cache persis: 'rajaongkir_origin_15157'
        $originId = Cache::rememberForever($cacheKey, function () use ($postalCode) {
            $results = $this->searchDestination($postalCode, 15, 0);

            if (empty($results)) {
                // Fallback pencarian menggunakan nama wilayah Karang Tengah Kota Tangerang
                $results = $this->searchDestination('Karang Tengah Tangerang', 15, 0);
            }

            if (empty($results)) {
                return null;
            }

            // Prioritaskan kecocokan kode pos + Karang Mulya / Karang Tengah
            foreach ($results as $item) {
                $labelUpper = strtoupper((string) ($item['label'] ?? ''));
                $subUpper = strtoupper((string) ($item['subdistrict_name'] ?? ''));
                $distUpper = strtoupper((string) ($item['district_name'] ?? ''));

                if ((string) ($item['zip_code'] ?? '') === $postalCode &&
                    (str_contains($subUpper, 'KARANG MULYA') || str_contains($distUpper, 'KARANG TENGAH') || str_contains($labelUpper, 'KARANG TENGAH'))) {
                    return $item['id'];
                }
            }

            foreach ($results as $item) {
                if ((string) ($item['zip_code'] ?? '') === $postalCode) {
                    return $item['id'];
                }
            }

            return $results[0]['id'] ?? null;
        });

        // Jangan simpan nilai kosong di cache jika sebelumnya gagal terhubung
        if (empty($originId)) {
            Cache::forget($cacheKey);
            return null;
        }

        return $originId;
    }

    /**
     * Hitung ongkos kirim domestik dari origin toko ke destinasi tujuan.
     *
     * @return array{success: bool, message?: string, origin_id?: int|string|null, services: array<int, array<string, mixed>>}
     */
    public function calculateCost(int|string $destinationId, int $weight, string $courier): array
    {
        $courierCode = strtolower(trim($courier));
        $normalizedWeight = max(100, (int) $weight);

        if ($this->apiKey === '') {
            return [
                'success' => false,
                'message' => 'Konfigurasi API Key RajaOngkir belum diatur.',
                'services' => [],
            ];
        }

        $originId = $this->getOriginId();
        if (empty($originId)) {
            return [
                'success' => false,
                'message' => 'Lokasi asal pengiriman toko belum dapat ditemukan dari layanan ekspedisi.',
                'services' => [],
            ];
        }

        if (empty($destinationId) || $courierCode === '') {
            return [
                'success' => false,
                'message' => 'Tujuan pengiriman dan kurir ekspedisi wajib dipilih.',
                'services' => [],
            ];
        }

        try {
            $response = $this->client()
                ->asForm()
                ->post($this->baseUrl . '/calculate/domestic-cost', [
                    'origin' => $originId,
                    'destination' => $destinationId,
                    'weight' => $normalizedWeight,
                    'courier' => $courierCode,
                    'price' => 'lowest',
                ]);

            if (!$response->successful()) {
                $errorBody = $response->json();
                $apiMsg = $errorBody['meta']['message'] ?? $errorBody['message'] ?? 'Layanan ongkos kirim sedang sibuk atau kurir tidak tersedia.';

                Log::warning('RajaOngkir calculateCost HTTP error', [
                    'status' => $response->status(),
                    'origin' => $originId,
                    'destination' => $destinationId,
                    'weight' => $normalizedWeight,
                    'courier' => $courierCode,
                    'body' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'message' => $apiMsg,
                    'origin_id' => $originId,
                    'services' => [],
                ];
            }

            $json = $response->json();
            $rows = $json['data'] ?? [];

            if (!is_array($rows)) {
                return [
                    'success' => true,
                    'origin_id' => $originId,
                    'services' => [],
                ];
            }

            $services = array_values(array_filter(array_map(function ($row) use ($courierCode) {
                if (!is_array($row)) {
                    return null;
                }

                $cost = (int) ($row['cost'] ?? 0);
                if ($cost <= 0) {
                    return null;
                }

                $etd = trim((string) ($row['etd'] ?? ''));
                if ($etd !== '' && !preg_match('/hari|day/i', $etd)) {
                    $etdFormatted = $etd . ' Hari';
                } else {
                    $etdFormatted = preg_replace('/\bdays?\b/i', 'Hari', $etd) ?: 'Estimasi 2-4 Hari';
                }

                return [
                    'name' => $row['name'] ?? strtoupper($courierCode),
                    'code' => strtolower((string) ($row['code'] ?? $courierCode)),
                    'service' => $row['service'] ?? 'REG',
                    'description' => $row['description'] ?? ($row['service'] ?? 'Layanan Pengiriman'),
                    'cost' => $cost,
                    'etd' => trim((string) $etdFormatted),
                ];
            }, $rows)));

            return [
                'success' => true,
                'origin_id' => $originId,
                'services' => $services,
            ];
        } catch (Throwable $e) {
            Log::error('RajaOngkir calculateCost exception: ' . $e->getMessage(), [
                'destination' => $destinationId,
                'weight' => $normalizedWeight,
                'courier' => $courierCode,
            ]);

            return [
                'success' => false,
                'message' => 'Gagal menghubungi server ongkos kirim. Silakan coba beberapa saat lagi.',
                'services' => [],
            ];
        }
    }
}
