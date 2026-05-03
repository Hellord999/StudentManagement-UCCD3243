<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function users()
    {
        $users = User::withCount('events')
            ->with(['events' => function ($q) {
                $q->select('user_id', 'event_type');
            }])
            ->orderBy('name')
            ->get()
            ->map(function ($user) {
                $typeCounts = $user->events->groupBy('event_type')
                    ->map->count();
                return [
                    'id'           => $user->id,
                    'name'         => $user->name,
                    'email'        => $user->email,
                    'is_admin'     => $user->is_admin,
                    'registered'   => $user->created_at->format('d M Y'),
                    'total_events' => $user->events_count,
                    'university_events' => $typeCounts['University Event'] ?? 0,
                    'competitions' => $typeCounts['Competition'] ?? 0,
                    'workshops'    => $typeCounts['Workshop'] ?? 0,
                    'talks'        => $typeCounts['Talk'] ?? 0,
                    'conferences'  => $typeCounts['Conference'] ?? 0,
                    'seminars'     => $typeCounts['Seminar'] ?? 0,
                    'others'       => $typeCounts['Other'] ?? 0,
                ];
            });

        return view('admin.users', compact('users'));
    }
}
