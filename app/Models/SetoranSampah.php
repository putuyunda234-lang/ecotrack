<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SetoranSampah extends Model
{
    use HasFactory;

    protected $table = 'setoran_sampah';

    protected $fillable = [
        'user_id',
        'jenis_sampah_id',
        'berat_kg',
        'total_poin',
        'status',
        'tanggal_setor',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_setor' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jenisSampah()
    {
        return $this->belongsTo(JenisSampah::class);
    }

    // Helper: hitung total poin otomatis dari berat x poin_per_kg jenis sampah
    public static function hitungPoin(float $beratKg, int $poinPerKg): int
    {
        return (int) round($beratKg * $poinPerKg);
    }
}
