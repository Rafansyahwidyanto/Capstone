<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';

    protected $primaryKey = 'id_customer';

    public $timestamps = false;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_telp',
        'alamat',
        'destination_id',
        'destination_label',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Normalisasi pasangan destination_id dan destination_label agar selalu sinkron.
     *
     * @return array{destination_id: string|null, destination_label: string|null}
     */
    public static function normalizeDestinationPair(?string $destinationId, ?string $destinationLabel): array
    {
        $id = trim((string) $destinationId);
        $label = trim((string) $destinationLabel);

        if ($id === '' || $label === '') {
            return [
                'destination_id' => null,
                'destination_label' => null,
            ];
        }

        return [
            'destination_id' => $id,
            'destination_label' => $label,
        ];
    }
}
