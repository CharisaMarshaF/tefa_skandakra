<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalProduksi extends Model
{
    use HasFactory;

    protected $table = 'jadwal_produksi';

    protected $fillable = [
        'id_project',
        'id_kelasindustri',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'catatan',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'id_project');
    }

    public function kelasIndustri()
    {
        return $this->belongsTo(KelasIndustri::class, 'id_kelasindustri');
    }
}
