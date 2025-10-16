<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectProgress extends Model
{
    use HasFactory;

    protected $table = 'project_progress';

    protected $fillable = [
        'id_project',
        'id_siswa',
        'tanggal',
        'progress_percent',
        'deskripsi',
        'file_id',
        'submitted_by',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'id_project');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function file()
    {
        return $this->belongsTo(File::class, 'file_id');
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
