<?php

namespace App\Models;

use Database\Factories\LocationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    /** @use HasFactory<LocationFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'building',
        'room',
    ];

    /**
     * Laporan kerusakan fasilitas pada lokasi ini.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Nama lengkap lokasi (Gedung - Ruang).
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->building} - {$this->room}";
    }
}
