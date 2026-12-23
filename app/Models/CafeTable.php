<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/** Meja atau spot yang punya QR. type=general adalah satu-satunya QR umum (ambil di bar). */
class CafeTable extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(fn (self $table) => $table->qr_token ??= self::newToken());
    }

    public static function newToken(): string
    {
        return Str::random(24);
    }

    public function isGeneral(): bool
    {
        return $this->type === 'general';
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
