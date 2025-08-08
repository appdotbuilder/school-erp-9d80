<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Event;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get dashboard statistics based on user role
        $stats = $this->getDashboardStats($user);
        $recentActivities = $this->getRecentActivities($user);
        $upcomingEvents = $this->getUpcomingEvents($user);

        return Inertia::render('dashboard', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'upcomingEvents' => $upcomingEvents,
            'userType' => $user->user_type,
        ]);
    }

    /**
     * Get dashboard statistics based on user type.
     */
    protected function getDashboardStats($user): array
    {
        $stats = [];

        if ($user->isAdmin()) {
            $stats = [
                'totalUsers' => User::active()->count(),
                'totalStudents' => Student::active()->count(),
                'totalTeachers' => Teacher::active()->count(),
                'totalEvents' => Event::active()->count(),
                'totalAssets' => Asset::count(),
                'availableAssets' => Asset::available()->count(),
            ];
        } elseif ($user->isTeacher()) {
            $stats = [
                'myStudents' => Student::active()->count(), // This would be filtered by teacher's classes
                'upcomingEvents' => Event::active()->upcoming()->count(),
                'assignedAssets' => Asset::where('assigned_to', $user->id)->count(),
            ];
        } elseif ($user->isStudent() || $user->isParent()) {
            $stats = [
                'upcomingEvents' => Event::active()->public()->upcoming()->count(),
                'myRegistrations' => $user->eventRegistrations()->count(),
            ];
        }

        return $stats;
    }

    /**
     * Get recent activities for the user.
     */
    protected function getRecentActivities($user): array
    {
        // This would typically fetch from audit logs or activity feeds
        return [
            [
                'id' => 1,
                'type' => 'event_registration',
                'title' => 'Event Registration',
                'description' => 'Registered for Annual Sports Day',
                'timestamp' => now()->subHours(2)->toISOString(),
            ],
            [
                'id' => 2,
                'type' => 'profile_update',
                'title' => 'Profile Updated',
                'description' => 'Updated contact information',
                'timestamp' => now()->subDay()->toISOString(),
            ],
        ];
    }

    /**
     * Get upcoming events for the user.
     */
    protected function getUpcomingEvents($user): array
    {
        $query = Event::active()->upcoming()->limit(5);
        
        if (!$user->isAdmin()) {
            $query->where('is_public', true);
        }
        
        return $query->get()->map(function ($event) {
            return [
                'id' => $event->id,
                'title' => $event->title,
                'date' => $event->start_datetime->format('M j, Y'),
                'time' => $event->start_datetime->format('g:i A'),
                'location' => $event->location,
                'type' => $event->event_type,
            ];
        })->toArray();
    }
}