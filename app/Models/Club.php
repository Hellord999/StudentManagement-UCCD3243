<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'club_name', 
        'role', 
        'description', 
        'join_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
