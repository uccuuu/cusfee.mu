<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** Pengaturan toko (branding, pajak, teks ajakan QR, mode showcase) dalam bentuk key-value. */
class Setting extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $guarded = [];

    public const DEFAULTS = [
        'shop_name' => 'cusfee.mu',
        'qr_cta' => 'Scan di sini untuk pesan',
        'tax_percent' => '10',
        'service_percent' => '0',
        'opening_hours' => '08.00 – 22.00',
        'address' => 'Panakkukang, Makassar', // jalan & kecamatan saja, tanpa nomor rumah
        'instagram' => 'cusfee.mu',
        'showcase_mode' => '1',
    ];

    public static function get(string $key): ?string
    {
        $all = Cache::rememberForever('settings', fn () => self::query()->pluck('value', 'key')->all());

        return $all[$key] ?? self::DEFAULTS[$key] ?? null;
    }

    public static function put(string $key, ?string $value): void
    {
        self::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings');
    }
}
