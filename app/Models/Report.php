<?php

namespace App\Models;

use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Report extends Model
{
    /** @use HasFactory<ReportFactory> */
    use HasFactory;

    public const CATEGORY_LISTRIK = 'listrik';

    public const CATEGORY_AC = 'ac';

    public const CATEGORY_PROYEKTOR = 'proyektor';

    public const CATEGORY_FURNITUR = 'furnitur';

    public const CATEGORY_AIR = 'air';

    public const CATEGORY_JARINGAN = 'jaringan';

    public const CATEGORY_LAINNYA = 'lainnya';

    public const CATEGORIES = [
        self::CATEGORY_LISTRIK,
        self::CATEGORY_AC,
        self::CATEGORY_PROYEKTOR,
        self::CATEGORY_FURNITUR,
        self::CATEGORY_AIR,
        self::CATEGORY_JARINGAN,
        self::CATEGORY_LAINNYA,
    ];

    public const CATEGORY_LABELS = [
        self::CATEGORY_LISTRIK => 'Listrik',
        self::CATEGORY_AC => 'AC / Pendingin',
        self::CATEGORY_PROYEKTOR => 'Proyektor',
        self::CATEGORY_FURNITUR => 'Furnitur',
        self::CATEGORY_AIR => 'Air / Sanitasi',
        self::CATEGORY_JARINGAN => 'Jaringan / Internet',
        self::CATEGORY_LAINNYA => 'Lainnya',
    ];

    public const PRIORITY_RENDAH = 'rendah';

    public const PRIORITY_SEDANG = 'sedang';

    public const PRIORITY_TINGGI = 'tinggi';

    public const PRIORITIES = [
        self::PRIORITY_RENDAH,
        self::PRIORITY_SEDANG,
        self::PRIORITY_TINGGI,
    ];

    public const PRIORITY_LABELS = [
        self::PRIORITY_RENDAH => 'Rendah',
        self::PRIORITY_SEDANG => 'Sedang',
        self::PRIORITY_TINGGI => 'Tinggi',
    ];

    public const STATUS_BARU = 'baru';

    public const STATUS_DIVERIFIKASI = 'diverifikasi';

    public const STATUS_DIPROSES = 'diproses';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DITOLAK = 'ditolak';

    public const STATUSES = [
        self::STATUS_BARU,
        self::STATUS_DIVERIFIKASI,
        self::STATUS_DIPROSES,
        self::STATUS_SELESAI,
        self::STATUS_DITOLAK,
    ];

    public const ACTIVE_STATUSES = [
        self::STATUS_BARU,
        self::STATUS_DIVERIFIKASI,
        self::STATUS_DIPROSES,
    ];

    public const STATUS_LABELS = [
        self::STATUS_BARU => 'Menunggu Verifikasi',
        self::STATUS_DIVERIFIKASI => 'Diverifikasi',
        self::STATUS_DIPROSES => 'Diproses',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DITOLAK => 'Ditolak',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'location_id',
        'title',
        'description',
        'photo_path',
        'category',
        'priority',
        'status',
        'duplicate_of',
    ];

    /**
     * Pengguna (pelapor) yang membuat laporan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Lokasi fasilitas yang dilaporkan.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Riwayat perubahan status dan catatan tindak lanjut.
     */
    public function reportUpdates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class)->orderByDesc('id');
    }

    /**
     * Laporan induk jika laporan ini ditandai sebagai duplikat.
     */
    public function duplicateOf(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'duplicate_of');
    }

    /**
     * Daftar laporan duplikat yang digabung ke laporan ini.
     */
    public function duplicates(): HasMany
    {
        return $this->hasMany(Report::class, 'duplicate_of');
    }

    public function isEditableByPelapor(): bool
    {
        return $this->status === self::STATUS_BARU;
    }

    public function isFinalStatus(): bool
    {
        return $this->status === self::STATUS_SELESAI;
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? Storage::disk('public')->url($this->photo_path) : null;
    }

    /**
     * Menentukan apakah status saat ini boleh berpindah ke status tujuan.
     * Aturan bisnis: status tidak boleh mundur dari "selesai", status "diproses"
     * tidak mundur ke "baru"/"diverifikasi", dan "diverifikasi" tidak mundur ke "baru".
     */
    public function canTransitionTo(string $targetStatus): bool
    {
        if (! in_array($targetStatus, self::STATUSES, true)) {
            return false;
        }

        if ($this->status === self::STATUS_SELESAI && $targetStatus !== self::STATUS_SELESAI) {
            return false;
        }

        if (
            $this->status === self::STATUS_DIPROSES
            && in_array($targetStatus, [self::STATUS_BARU, self::STATUS_DIVERIFIKASI], true)
        ) {
            return false;
        }

        if ($this->status === self::STATUS_DIVERIFIKASI && $targetStatus === self::STATUS_BARU) {
            return false;
        }

        return true;
    }
}
