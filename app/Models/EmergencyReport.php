<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'details',
        'photo_path',
        'video_path',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}