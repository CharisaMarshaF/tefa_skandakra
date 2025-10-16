<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectGrade extends Model
{
    use HasFactory;

    protected $table = 'project_grades';

    protected $fillable = [
        'id_project',
        'id_siswa',
        'nilai',
        'feedback',
        'sertifikat_file_id',
        'graded_by',
        'graded_at',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'id_project');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function sertifikatFile()
    {
        return $this->belongsTo(File::class, 'sertifikat_file_id');
    }

    public function gradedBy()
    {
        return $this->belongsTo(User::class, 'graded_by');
    }
}
