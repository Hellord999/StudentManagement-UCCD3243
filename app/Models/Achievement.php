<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'achievement_title',
        'achievement_type',
        'issuer',
        'date_received',
        'description',
        'certificate_path',
        'certificate_name',
    ];

    protected $casts = [
        'date_received' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOfType($query, $type)
    {
        if ($type && $type !== 'all') {
            return $query->where('achievement_type', $type);
        }

        return $query;
    }

    public function scopeSearch($query, $term)
    {
        if ($term) {
            return $query->where(function ($q) use ($term) {
                $q->where('achievement_title', 'like', "%{$term}%")
                    ->orWhere('issuer', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        return $query;
    }

    /** @return string[] */
    public static function achievementTypes(): array
    {
        return [
            'Award',
            'Certificate',
            'Recognition',
            'Competition Result',
            'Other',
        ];
    }
}
