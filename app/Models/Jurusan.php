<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $table = 'jurusans';

    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
        'deskripsi',
        'kepala_jurusan',
        'foto',
    ];

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'id_jurusan');
    }

    public function guru()
    {
        return $this->hasMany(Guru::class, 'id_jurusan');
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'id_jurusan');
    }

    public function kelasIndustri()
    {
        return $this->hasMany(KelasIndustri::class, 'id_jurusan');
    }

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_jurusan');
    }

    public function bahan()
    {
        return $this->hasMany(Bahan::class, 'id_jurusan');
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'id_jurusan');
    }
}
