<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'id_user',
        'nis',
        'nisn',
        'nama_lengkap',
        'gender',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'phone',
        'email',
        'id_kelasindustri',
        'id_kelas',
        'id_jurusan',
        'angkatan',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan');
    }

    public function kelasIndustri()
    {
        return $this->belongsTo(KelasIndustri::class, 'id_kelasindustri');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function orangTua()
    {
        return $this->hasMany(OrangTua::class, 'id_siswa');
    }

    public function pengajuanKelasIndustri()
    {
        return $this->hasMany(PengajuanKelasIndustri::class, 'id_siswa');
    }
}
