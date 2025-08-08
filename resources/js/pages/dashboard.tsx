import AppLayout from '@/components/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/react';

interface Props {
    stats: {
        totalUsers?: number;
        totalStudents?: number;
        totalTeachers?: number;
        totalEvents?: number;
        totalAssets?: number;
        availableAssets?: number;
        myStudents?: number;
        upcomingEvents?: number;
        assignedAssets?: number;
        myRegistrations?: number;
    };
    recentActivities: Array<{
        id: number;
        type: string;
        title: string;
        description: string;
        timestamp: string;
    }>;
    upcomingEvents: Array<{
        id: number;
        title: string;
        date: string;
        time: string;
        location?: string;
        type: string;
    }>;
    userType: string;
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function Dashboard({ stats, recentActivities, upcomingEvents, userType }: Props) {
    const getStatCards = () => {
        const cards = [];
        
        if (userType === 'admin' || userType === 'yayasan') {
            cards.push(
                { label: 'Total Users', value: stats.totalUsers || 0, icon: '👥', color: 'bg-blue-500' },
                { label: 'Students', value: stats.totalStudents || 0, icon: '🎓', color: 'bg-green-500' },
                { label: 'Teachers', value: stats.totalTeachers || 0, icon: '👨‍🏫', color: 'bg-purple-500' },
                { label: 'Events', value: stats.totalEvents || 0, icon: '📅', color: 'bg-orange-500' }
            );
        } else if (userType === 'teacher') {
            cards.push(
                { label: 'My Students', value: stats.myStudents || 0, icon: '🎓', color: 'bg-green-500' },
                { label: 'Upcoming Events', value: stats.upcomingEvents || 0, icon: '📅', color: 'bg-orange-500' },
                { label: 'Assigned Assets', value: stats.assignedAssets || 0, icon: '📚', color: 'bg-blue-500' }
            );
        } else {
            cards.push(
                { label: 'Upcoming Events', value: stats.upcomingEvents || 0, icon: '📅', color: 'bg-orange-500' },
                { label: 'My Registrations', value: stats.myRegistrations || 0, icon: '✅', color: 'bg-green-500' }
            );
        }
        
        return cards;
    };

    const formatDate = (timestamp: string) => {
        return new Date(timestamp).toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    };

    const getActivityIcon = (type: string) => {
        switch (type) {
            case 'event_registration': return '📅';
            case 'profile_update': return '👤';
            case 'login': return '🔐';
            case 'grade_update': return '📝';
            default: return '📋';
        }
    };

    const getEventIcon = (type: string) => {
        switch (type) {
            case 'meeting': return '💼';
            case 'workshop': return '🔧';
            case 'conference': return '🎤';
            case 'celebration': return '🎉';
            case 'sports': return '⚽';
            case 'academic': return '📚';
            default: return '📅';
        }
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            
            <div className="space-y-6">
                {/* Welcome Header */}
                <div className="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-6 text-white">
                    <h1 className="text-2xl font-bold mb-2">
                        Welcome to EduManage! 🏫
                    </h1>
                    <p className="text-blue-100">
                        {userType === 'admin' || userType === 'yayasan' 
                            ? 'Monitor your school\'s performance and manage all aspects of your educational institution.'
                            : userType === 'teacher'
                            ? 'Manage your classes, track student progress, and stay updated with school activities.'
                            : 'Stay connected with your school community and track your academic journey.'
                        }
                    </p>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    {getStatCards().map((card, index) => (
                        <div key={index} className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm font-medium text-gray-600 dark:text-gray-400">{card.label}</p>
                                    <p className="text-3xl font-bold text-gray-900 dark:text-white">{card.value}</p>
                                </div>
                                <div className={`w-12 h-12 ${card.color} rounded-lg flex items-center justify-center text-white text-xl`}>
                                    {card.icon}
                                </div>
                            </div>
                        </div>
                    ))}
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {/* Recent Activities */}
                    <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                        <h2 className="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                            📈 Recent Activities
                        </h2>
                        <div className="space-y-4">
                            {recentActivities.length > 0 ? (
                                recentActivities.map((activity) => (
                                    <div key={activity.id} className="flex items-start space-x-3">
                                        <div className="text-2xl">{getActivityIcon(activity.type)}</div>
                                        <div className="flex-1 min-w-0">
                                            <p className="text-sm font-medium text-gray-900 dark:text-white">
                                                {activity.title}
                                            </p>
                                            <p className="text-sm text-gray-500 dark:text-gray-400">
                                                {activity.description}
                                            </p>
                                            <p className="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                                {formatDate(activity.timestamp)}
                                            </p>
                                        </div>
                                    </div>
                                ))
                            ) : (
                                <p className="text-gray-500 dark:text-gray-400 text-center py-8">
                                    No recent activities found.
                                </p>
                            )}
                        </div>
                    </div>

                    {/* Upcoming Events */}
                    <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                        <h2 className="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                            📅 Upcoming Events
                        </h2>
                        <div className="space-y-4">
                            {upcomingEvents.length > 0 ? (
                                upcomingEvents.map((event) => (
                                    <div key={event.id} className="flex items-start space-x-3">
                                        <div className="text-2xl">{getEventIcon(event.type)}</div>
                                        <div className="flex-1 min-w-0">
                                            <p className="text-sm font-medium text-gray-900 dark:text-white">
                                                {event.title}
                                            </p>
                                            <p className="text-sm text-gray-500 dark:text-gray-400">
                                                {event.date} at {event.time}
                                            </p>
                                            {event.location && (
                                                <p className="text-xs text-gray-400 dark:text-gray-500">
                                                    📍 {event.location}
                                                </p>
                                            )}
                                        </div>
                                    </div>
                                ))
                            ) : (
                                <p className="text-gray-500 dark:text-gray-400 text-center py-8">
                                    No upcoming events found.
                                </p>
                            )}
                        </div>
                    </div>
                </div>

                {/* Quick Actions */}
                <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                    <h2 className="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                        ⚡ Quick Actions
                    </h2>
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                        {userType === 'admin' || userType === 'yayasan' ? (
                            <>
                                <a href="/students" className="flex items-center space-x-2 p-3 rounded-lg bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/30 transition-colors">
                                    <span className="text-xl">👥</span>
                                    <span className="text-sm font-medium text-blue-700 dark:text-blue-300">Manage Students</span>
                                </a>
                                <a href="/events" className="flex items-center space-x-2 p-3 rounded-lg bg-green-50 hover:bg-green-100 dark:bg-green-900/20 dark:hover:bg-green-900/30 transition-colors">
                                    <span className="text-xl">📅</span>
                                    <span className="text-sm font-medium text-green-700 dark:text-green-300">Manage Events</span>
                                </a>
                                <a href="/teachers" className="flex items-center space-x-2 p-3 rounded-lg bg-purple-50 hover:bg-purple-100 dark:bg-purple-900/20 dark:hover:bg-purple-900/30 transition-colors">
                                    <span className="text-xl">👨‍🏫</span>
                                    <span className="text-sm font-medium text-purple-700 dark:text-purple-300">Manage Teachers</span>
                                </a>
                                <a href="/reports" className="flex items-center space-x-2 p-3 rounded-lg bg-orange-50 hover:bg-orange-100 dark:bg-orange-900/20 dark:hover:bg-orange-900/30 transition-colors">
                                    <span className="text-xl">📊</span>
                                    <span className="text-sm font-medium text-orange-700 dark:text-orange-300">View Reports</span>
                                </a>
                            </>
                        ) : (
                            <>
                                <a href="/events" className="flex items-center space-x-2 p-3 rounded-lg bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/30 transition-colors">
                                    <span className="text-xl">📅</span>
                                    <span className="text-sm font-medium text-blue-700 dark:text-blue-300">View Events</span>
                                </a>
                                <a href="/profile" className="flex items-center space-x-2 p-3 rounded-lg bg-green-50 hover:bg-green-100 dark:bg-green-900/20 dark:hover:bg-green-900/30 transition-colors">
                                    <span className="text-xl">👤</span>
                                    <span className="text-sm font-medium text-green-700 dark:text-green-300">My Profile</span>
                                </a>
                            </>
                        )}
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}