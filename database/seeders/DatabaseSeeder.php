<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use App\Models\Achievement;
use App\Models\Merit;
use App\Models\Club;
use App\Enums\EventType;
use App\Enums\ParticipationRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create System Administrator
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@demo.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        // Define a pool of realistic Merit Activities categorized by Core Components
        $meritPool = [
            'Communication and Language Skills' => [
                ['name' => 'Advanced English Debate', 'pts' => 20, 'hrs' => 5],
                ['name' => 'Mandarin Proficiency Workshop', 'pts' => 15, 'hrs' => 3],
                ['name' => 'Effective Pitching Seminar', 'pts' => 10, 'hrs' => 2],
                ['name' => 'Creative Writing Competition', 'pts' => 25, 'hrs' => 4],
            ],
            'Digital Literacy and Technological Skills' => [
                ['name' => 'AI & Machine Learning Intro', 'pts' => 30, 'hrs' => 8],
                ['name' => 'Cybersecurity Essentials', 'pts' => 20, 'hrs' => 6],
                ['name' => 'Cloud Computing Fundamentals', 'pts' => 25, 'hrs' => 10],
                ['name' => 'Mobile App UI/UX Design', 'pts' => 15, 'hrs' => 4],
            ],
            'Moral and Professional Ethics' => [
                ['name' => 'Integrity in Leadership Talk', 'pts' => 10, 'hrs' => 2],
                ['name' => 'Community Service: Beach Cleanup', 'pts' => 15, 'hrs' => 5],
                ['name' => 'Animal Shelter Volunteering', 'pts' => 20, 'hrs' => 8],
                ['name' => 'Ethical Hacking Awareness', 'pts' => 10, 'hrs' => 3],
            ],
            'Emotional Intelligence, Cultural Intelligence and Collaborative Skills' => [
                ['name' => 'Multicultural Festival Coordinator', 'pts' => 40, 'hrs' => 15],
                ['name' => 'Team Building Retreat Facilitator', 'pts' => 30, 'hrs' => 10],
                ['name' => 'Peer Mentoring Programme', 'pts' => 20, 'hrs' => 12],
                ['name' => 'International Exchange Buddy', 'pts' => 15, 'hrs' => 6],
            ],
            'Thinking Skills and Scientific Approach' => [
                ['name' => 'Science Innovation Challenge', 'pts' => 35, 'hrs' => 12],
                ['name' => 'Critical Thinking Workshop', 'pts' => 10, 'hrs' => 3],
                ['name' => 'Data Analytics Hackathon', 'pts' => 30, 'hrs' => 15],
            ]
        ];

        // 2. Define 4 Student Profiles
        $students = [
            [
                'name' => 'YiXuan',
                'email' => 'yixuan@demo.com',
                'merits' => [
                    ['name' => 'Public Speaking Level 1', 'cat' => 'Communication and Language Skills', 'pts' => 20, 'hrs' => 4, 'desc' => 'Completed introductory course.'],
                    ['name' => 'Digital Marketing Workshop', 'cat' => 'Digital Literacy and Technological Skills', 'pts' => 15, 'hrs' => 6, 'desc' => 'SEO fundamentals.'],
                ]
            ],
            [
                'name' => 'YiHerng',
                'email' => 'yiherng@demo.com',
                'merits' => [
                    ['name' => 'Charity Food Fair Organizer', 'cat' => 'Emotional Intelligence, Cultural Intelligence and Collaborative Skills', 'pts' => 50, 'hrs' => 12, 'desc' => 'Led a team to raise funds.'],
                ]
            ],
            [
                'name' => 'YuZhan',
                'email' => 'yuzhan@demo.com',
                'merits' => [
                    ['name' => 'Python Programming Basics', 'cat' => 'Digital Literacy and Technological Skills', 'pts' => 30, 'hrs' => 10, 'desc' => 'Learned fundamental syntax.'],
                    ['name' => 'Blood Donation Campaign', 'cat' => 'Moral and Professional Ethics', 'pts' => 10, 'hrs' => 2, 'desc' => 'Registration assistant.'],
                ]
            ],
            [
                'name' => 'Choong Khar Men',
                'email' => 'ckm@demo.com',
                'merits' => [],
                'clubs' => [
                    ['club_name' => 'Computer Science Society', 'role' => 'President', 'description' => 'Student-led community.', 'join_date' => '2026-02-01'],
                    ['club_name' => 'Marketing Society', 'role' => 'Member', 'description' => 'Business strategy focus.', 'join_date' => '2026-05-01'],
                ]
            ],
        ];

        foreach ($students as $studentData) {
            $user = User::create([
                'name' => $studentData['name'],
                'email' => $studentData['email'],
                'password' => Hash::make('password123'),
                'is_admin' => false,
            ]);

            // Track how many merits this user has
            $currentMeritCount = 0;

            // Seed specific manual merits first
            foreach ($studentData['merits'] as $m) {
                Merit::create([
                    'user_id'       => $user->id,
                    'activity_name' => $m['name'],
                    'category'      => $m['cat'],
                    'merit_points'  => $m['pts'],
                    'hours'         => $m['hrs'],
                    'description'   => $m['desc'],
                    'start_date'    => Carbon::now()->subMonths(rand(7, 12)),
                    'organizer'     => 'UTAR DSSC',
                ]);
                $currentMeritCount++;
            }

            // Fill the rest up to at least 10 records using the merit pool
            while ($currentMeritCount < 10) {
                $category = array_rand($meritPool);
                $activity = $meritPool[$category][array_rand($meritPool[$category])];

                Merit::create([
                    'user_id'       => $user->id,
                    'activity_name' => $activity['name'],
                    'category'      => $category,
                    'merit_points'  => $activity['pts'],
                    'hours'         => $activity['hrs'],
                    'description'   => 'Automatically generated record for portfolio completeness.',
                    'start_date'    => Carbon::now()->subMonths(rand(1, 6)),
                    'organizer'     => 'University Student Council',
                ]);
                $currentMeritCount++;
            }

            // Seed Clubs
            if (isset($studentData['clubs'])) {
                foreach ($studentData['clubs'] as $clubData) {
                    Club::create([
                        'user_id'     => $user->id,
                        'club_name'   => $clubData['club_name'],
                        'role'        => $clubData['role'],
                        'description' => $clubData['description'],
                        'join_date'   => $clubData['join_date'],
                    ]);
                }
            }

            // Seed specific Events (Simplified for brevity)
            Event::create([
                'user_id' => $user->id,
                'event_name' => 'Standard University Event ' . $user->name,
                'event_type' => EventType::Seminar,
                'event_date' => Carbon::now()->addDays(rand(5, 20)),
                'organizer' => 'Faculty Office',
                'venue' => 'Main Hall',
                'participation_role' => ParticipationRole::Participant,
                'description' => 'General participation record.',
            ]);

            // Seed a sample Achievement
            Achievement::create([
                'user_id' => $user->id,
                'achievement_title' => 'Achievement for ' . $user->name,
                'achievement_type' => 'Certificate',
                'issuer' => 'UTAR',
                'date_received' => Carbon::now()->subMonths(2),
                'description' => 'Successfully completed the co-curricular orientation program.',
            ]);
        }
    }
}
