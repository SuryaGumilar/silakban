<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_detail_bantuan',
        'jenis_laporan',
        'keterangan',
        'tgl_laporan',
        'tgl_kejadian',
        'tgl_monitoring',
        'jantan',
        'betina',
        'populasi_akhir_jantan',
        'populasi_akhir_betina',
        'total_populasi_akhir',
        'id_peternak',
        'id_pengguna',
        'foto_laporan',
        'foto_monitoring',
        'catatan_petugas'
    ];

    protected $casts = [
        'tgl_laporan' => 'date',
        'tgl_kejadian' => 'date',
        'tgl_monitoring' => 'datetime',
        'validated_at' => 'datetime',
        'jantan' => 'integer',
        'betina' => 'integer',
        'populasi_akhir_jantan' => 'integer',
        'populasi_akhir_betina' => 'integer',
        'total_populasi_akhir' => 'integer',
    ];

    // ===========================
    // RELATIONSHIPS
    // ===========================

    public function detailBantuan()
    {
        return $this->belongsTo(DetailBantuan::class, 'id_detail_bantuan', 'id_detail_bantuan');
    }

    public function peternak()
    {
        return $this->belongsTo(Peternak::class, 'id_peternak', 'id_peternak');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    // ===========================
    // ACCESSORS
    // ===========================

    public function getTotalAttribute()
    {
        return $this->jantan + $this->betina;
    }

    public function getPerubahanColorAttribute()
    {
        if (in_array($this->jenis_laporan, ['lahir'])) return 'text-green-600';
        if (in_array($this->jenis_laporan, ['mati', 'hilang', 'dijual'])) return 'text-red-600';
        return 'text-gray-600';
    }

    public function getPerubahanIconAttribute()
    {
        if (in_array($this->jenis_laporan, ['lahir'])) return '↗️';
        if (in_array($this->jenis_laporan, ['mati', 'hilang', 'dijual'])) return '↘️';
        return '➡️';
    }

    public function getNamaJenisLaporanAttribute()
    {
        $names = [
            'lahir' => 'Kelahiran',
            'mati' => 'Kematian',
            'hilang' => 'Hilang',
            'dijual' => 'Dijual'
        ];
        return $names[$this->jenis_laporan] ?? 'Tidak Diketahui';
    }

    public function getJenisLaporanFormattedAttribute()
    {
        return ucfirst($this->jenis_laporan);
    }

    public function getFotoLaporanUrlAttribute()
    {
        return $this->foto_laporan ? asset('storage/' . $this->foto_laporan) : null;
    }

    public function getFotoMonitoringUrlAttribute()
    {
        return $this->foto_monitoring ? asset('storage/' . $this->foto_monitoring) : null;
    }

    // ===========================
    // SCOPES
    // ===========================

    public function scopeToday($query)
    {
        return $query->whereDate('tgl_laporan', now()->toDateString());
    }

    public function scopeByPeternak($query, $peternakId)
    {
        return $query->where('id_peternak', $peternakId);
    }
}
