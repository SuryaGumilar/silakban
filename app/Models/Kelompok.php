<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelompok extends Model
{
    use HasFactory;

    protected $table = 'kelompok';
    protected $primaryKey = 'id_kelompok';

    protected $fillable = [
        'nama_kelompok', 'kecamatan', 'desa', 'alamat', 
        'sk_pembentukan', 'tgl_pembentukan'
    ];

    protected $casts = [
        'tgl_pembentukan' => 'date',
    ];

    public function peternak()
    {
        return $this->hasMany(Peternak::class, 'id_kelompok', 'id_kelompok');
    }

    public function anggotaKelompok()
    {
        return $this->hasMany(AnggotaKelompok::class, 'id_kelompok', 'id_kelompok');
    }

    public function detailBantuan()
    {
        return $this->hasMany(DetailBantuan::class, 'id_kelompok', 'id_kelompok');
    }

    public function getAlamatLengkapAttribute()
    {
        return $this->alamat . ', ' . $this->desa . ', ' . $this->kecamatan;
    }
}
