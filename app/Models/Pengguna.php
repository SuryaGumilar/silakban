<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Pengguna extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama', 'tgl_lahir', 'foto', 'username', 
        'password', 'role'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'tgl_lahir' => 'date',
    ];

    public function peternak()
    {
        return $this->hasOne(Peternak::class, 'id_pengguna', 'id_pengguna');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_pengguna', 'id_pengguna');
    }

    public function getAuthIdentifierName()
    {
        return 'id_pengguna';
    }

    public function getFotoUrlAttribute()
    {
        return $this->foto ? asset('storage/' . $this->foto) : asset('images/default-avatar.png');
    }
}
