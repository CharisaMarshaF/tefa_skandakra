<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanKelasIndustri extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_kelas_industri';

    protected $fillable = [
        'id_siswa',
        'id_lowongan',
        'id_posisi',
        'status',
        'catatan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class, 'id_lowongan');
    }

    public function posisi()
    {
        return $this->belongsTo(LowonganPosisi::class, 'id_posisi');
    }
}
