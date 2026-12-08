<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SafetyReport extends Model
{
    use HasFactory;

    protected $table = 'safety_reports'; 

    protected $fillable = [
        'user_id',
        'status_type',
        'location',
        'details',
        'media_path',
        'status' 
    ];
}