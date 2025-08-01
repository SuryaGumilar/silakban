<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailBantuan extends Model
{
    use HasFactory;

    protected $table = 'detail_bantuan';
    protected $primaryKey = 'id_detail_bantuan';

    protected $fillable = [
        'id_kelompok', 'tahun_anggaran', 'sumber_dana', 'nomor_proposal',
        'tgl_proposal', 'nphd', 'nomor_nphd', 'nomor_ba_serah_terima',
        'tgl_ba_serah_terima', 'jenis_ternak', 'populasi_awal_jantan',
        'populasi_awal_betina', 'total_populasi_awal', 'populasi_akhir_jantan',
        'populasi_akhir_betina', 'total_populasi_akhir',
    ];

    protected $casts = [
        'tahun_anggaran' => 'integer',
        'tgl_proposal' => 'date',
        'tgl_ba_serah_terima' => 'date',
        'populasi_awal_jantan' => 'integer',
        'populasi_awal_betina' => 'integer',
        'total_populasi_awal' => 'integer',
        'populasi_akhir_jantan' => 'integer',
        'populasi_akhir_betina' => 'integer',
        'total_populasi_akhir' => 'integer',
    ];

    public function kelompok()
    {
        return $this->belongsTo(Kelompok::class, 'id_kelompok', 'id_kelompok');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_detail_bantuan', 'id_detail_bantuan');
    }

    public function getIconHewanAttribute()
    {
        $icons = [
            'sapi' => '🐄',
            'sapi_perah' => '🐄',
            'kerbau' => '🐃',
            'domba' => '🐑',
            'kambing' => '🐐',
            'unggas_petelur' => '🐓'
        ];
        return $icons[$this->jenis_ternak] ?? '🐄';
    }

    public function getNamaJenisTernakAttribute()
    {
        $names = [
            'sapi' => 'Sapi',
            'sapi_perah' => 'Sapi Perah',
            'kerbau' => 'Kerbau',
            'domba' => 'Domba',
            'kambing' => 'Kambing',
            'unggas_petelur' => 'Unggas Petelur'
        ];
        return $names[$this->jenis_ternak] ?? 'Tidak Diketahui';
    }
}