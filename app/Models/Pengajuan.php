<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengajuan extends Authenticatable
{

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'judul',
        'description',
        'user_id',
        'is_valid',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function questions()
    {
        return $this->belongsToMany(
            Questions::class,
            'pengajuan_questions',
            'pengajuan_id',
            'question_id'
        )->withTimestamps();
    }

    public function answer()
    {
        return $this->hasMany(Answers::class, 'pengajuan_user_id', 'id');
    }
}
