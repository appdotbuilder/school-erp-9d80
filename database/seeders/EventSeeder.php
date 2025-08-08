<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@edumanage.com')->first();
        $principal = User::where('email', 'principal@edumanage.com')->first();
        
        if (!$admin || !$principal) {
            $this->command->warn('Admin or Principal user not found. Please run UserSeeder first.');
            return;
        }

        $events = [
            [
                'title' => 'Annual Sports Day 2024',
                'description' => 'Join us for our annual sports competition featuring various athletic events for all grade levels. Students will compete in track and field events, team sports, and fun activities.',
                'event_type' => 'sports',
                'start_datetime' => now()->addDays(15)->setTime(8, 0),
                'end_datetime' => now()->addDays(15)->setTime(16, 0),
                'location' => 'Main School Field',
                'max_participants' => 500,
                'is_public' => true,
                'requires_registration' => true,
                'registration_fee' => 0,
                'created_by' => $principal->id,
                'metadata' => [
                    'categories' => ['Elementary', 'Middle School', 'High School'],
                    'events' => ['100m Sprint', 'Long Jump', 'Relay Race', 'Football', 'Basketball'],
                ],
            ],
            [
                'title' => 'Science Fair Showcase',
                'description' => 'Students present their innovative science projects and experiments. Parents and community members are invited to see our future scientists in action.',
                'event_type' => 'academic',
                'start_datetime' => now()->addDays(22)->setTime(9, 0),
                'end_datetime' => now()->addDays(22)->setTime(15, 0),
                'location' => 'School Auditorium',
                'max_participants' => 200,
                'is_public' => true,
                'requires_registration' => true,
                'registration_fee' => 0,
                'created_by' => $admin->id,
                'metadata' => [
                    'categories' => ['Biology', 'Chemistry', 'Physics', 'Environmental Science'],
                    'prizes' => ['Best Innovation', 'Most Creative', 'Environmental Impact'],
                ],
            ],
            [
                'title' => 'Parent-Teacher Conference',
                'description' => 'Meet with your child\'s teachers to discuss academic progress, behavior, and development goals for the semester.',
                'event_type' => 'meeting',
                'start_datetime' => now()->addDays(8)->setTime(14, 0),
                'end_datetime' => now()->addDays(8)->setTime(18, 0),
                'location' => 'Classroom Buildings',
                'max_participants' => 100,
                'is_public' => false,
                'requires_registration' => true,
                'registration_fee' => 0,
                'created_by' => $principal->id,
                'metadata' => [
                    'appointment_required' => true,
                    'duration_per_meeting' => '15 minutes',
                ],
            ],
            [
                'title' => 'Cultural Festival 2024',
                'description' => 'Celebrate diversity and culture with performances, food stalls, and cultural exhibitions from our international student community.',
                'event_type' => 'celebration',
                'start_datetime' => now()->addDays(30)->setTime(10, 0),
                'end_datetime' => now()->addDays(30)->setTime(20, 0),
                'location' => 'School Courtyard',
                'max_participants' => 800,
                'is_public' => true,
                'requires_registration' => false,
                'registration_fee' => 0,
                'created_by' => $admin->id,
                'metadata' => [
                    'featured_countries' => ['Indonesia', 'Japan', 'India', 'Brazil', 'Nigeria'],
                    'activities' => ['Cultural Performances', 'Food Festival', 'Art Exhibition'],
                ],
            ],
            [
                'title' => 'Digital Literacy Workshop',
                'description' => 'Learn essential digital skills including online safety, research techniques, and productivity tools. Open for parents and students.',
                'event_type' => 'workshop',
                'start_datetime' => now()->addDays(12)->setTime(13, 0),
                'end_datetime' => now()->addDays(12)->setTime(17, 0),
                'location' => 'Computer Laboratory',
                'max_participants' => 40,
                'is_public' => true,
                'requires_registration' => true,
                'registration_fee' => 25.00,
                'created_by' => $admin->id,
                'metadata' => [
                    'topics' => ['Internet Safety', 'Research Skills', 'Microsoft Office', 'Google Workspace'],
                    'materials_provided' => true,
                    'certificate' => true,
                ],
            ],
            [
                'title' => 'Graduation Ceremony 2024',
                'description' => 'Join us in celebrating our graduating class as they transition to the next phase of their educational journey.',
                'event_type' => 'celebration',
                'start_datetime' => now()->addMonths(2)->setTime(17, 0),
                'end_datetime' => now()->addMonths(2)->setTime(20, 0),
                'location' => 'Main Auditorium',
                'max_participants' => 300,
                'is_public' => false,
                'requires_registration' => true,
                'registration_fee' => 0,
                'created_by' => $principal->id,
                'metadata' => [
                    'dress_code' => 'Formal attire required',
                    'reception' => 'Light refreshments will be served',
                ],
            ],
        ];

        foreach ($events as $eventData) {
            Event::updateOrCreate(
                ['title' => $eventData['title']],
                $eventData
            );
        }
    }
}