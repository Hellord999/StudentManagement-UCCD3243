<?php

namespace App\Models;

use App\Enums\EventType;
use App\Enums\ParticipationRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_name',
        'event_type',
        'event_date',
        'event_end_date',
        'organizer',
        'venue',
        'participation_role',
        'description',
        'attachment_path',
        'attachment_name',
        'poster_path',
        'poster_name',
    ];

    protected $casts = [
        'event_date'         => 'date',
        'event_end_date'     => 'date',
        'event_type'         => EventType::class,
        'participation_role' => ParticipationRole::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOfType($query, $type)
    {
        if ($type && $type !== 'all') {
            return $query->where('event_type', $type);
        }
        return $query;
    }

    public function scopeOfRole($query, $role)
    {
        if ($role && $role !== 'all') {
            return $query->where('participation_role', $role);
        }
        return $query;
    }

    public function scopeSearch($query, $term)
    {
        if ($term) {
            return $query->where(function ($q) use ($term) {
                $q->where('event_name', 'like', "%{$term}%")
                  ->orWhere('organizer', 'like', "%{$term}%")
                  ->orWhere('venue', 'like', "%{$term}%");
            });
        }
        return $query;
    }

    /** @return string[] */
    public static function eventTypes(): array
    {
        return EventType::values();
    }

    /** @return string[] */
    public static function participationRoles(): array
    {
        return ParticipationRole::values();
    }
}