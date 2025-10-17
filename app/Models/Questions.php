<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questions extends Model
{
    use HasFactory;

    protected $table = 'questions';
    protected $fillable = [
        "question_text",
        "cluster",
    ];
    
    public function pengajuans()
    {
        return $this->belongsToMany(
            Pengajuan::class,      // Model tujuan relasi
            'pengajuan_questions',     // Nama tabel pivot
            'question_id',            // Foreign key di tabel pivot untuk model ini (Questions)
            'pengajuan_id'         // Foreign key di tabel pivot untuk model Pengajuan
        )->withTimestamps();
    }
}
