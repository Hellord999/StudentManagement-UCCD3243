<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merit extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'user_id',
        'activity_name',
        'category',
        'hours',
        'merit_points',
        'start_date',
        'end_date',
        'organizer',
        'description',
        'proof_path',
        'proof_name',
    ];

   
    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'hours'        => 'decimal:2',
        'merit_points' => 'integer',
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
    public function scopeOfCategory($query, $category)
    {
        if ($category && $category !== 'all') {
            return $query->where('category', $category);
        }
        return $query;
    }

   
    public function scopeSearch($query, $term)
    {
        if ($term) {
            return $query->where(function ($q) use ($term) {
                $q->where('activity_name', 'like', "%{$term}%")
                    ->orWhere('organizer', 'like', "%{$term}%");
            });
        }
        return $query;
    }

   
    public static function getCertificationLevel($totalPoints)
    {
        if ($totalPoints >= 151) return 'Platinum';
        if ($totalPoints >= 126) return 'Distinction';
        if ($totalPoints >= 101) return 'Merit';
        if ($totalPoints >= 100) return 'Pass';
        return 'In Progress';
    }

   
    public static function meritCategories(): array
    {
        return [
            'Communication and Language Skills',
            'Cognitive, Adaptability & Innovative Skills',
            'Complex Problem Solving & Decision Making',
            'Critical and Analytical Thinking',
            'Emotional Intelligence, Cultural Intelligence and Collaborative Skills',
            'Moral and Professional Ethics',
            'Leadership Skills',
            'Growth Mindset and Lifelong Learning',
            'Entrepreneurship Skills',
            'Digital Literacy and Technological Skills',
        ];
    }
}
