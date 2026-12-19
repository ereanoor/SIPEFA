<?php

namespace App\Models;

use Database\Factories\ReportUpdateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportUpdate extends Model
{
    /** @use HasFactory<ReportUpdateFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'report_id',
        'user_id',
        'status',
        'note',
    ];

    /**
     * Laporan terkait riwayat tindak lanjut ini.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Pengguna (pelapor atau petugas) yang mencatat perubahan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
