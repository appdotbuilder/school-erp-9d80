import AppLayout from '@/components/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';

interface Event {
    id: number;
    title: string;
    description?: string;
    event_type: string;
    start_datetime: string;
    end_datetime: string;
    location?: string;
    max_participants?: number;
    is_public: boolean;
    requires_registration: boolean;
    registration_fee: number;
    status: string;
    creator: {
        name: string;
    };
    registrations_count?: number;
}

interface Props {
    events: {
        data: Event[];
        links: Array<{ url?: string; label: string; active: boolean }>;
        meta: {
            current_page: number;
            last_page: number;
            per_page: number;
            total: number;
        };
    };
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Events',
        href: '/events',
    },
];

export default function EventsIndex({ events }: Props) {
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

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'active': return 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-300';
            case 'cancelled': return 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-300';
            case 'completed': return 'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-300';
            default: return 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-300';
        }
    };

    const formatDate = (dateString: string) => {
        const date = new Date(dateString);
        return {
            date: date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),
            time: date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
        };
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Events Management" />
            
            <div className="space-y-6">
                {/* Header */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
                            📅 Events Management
                        </h1>
                        <p className="text-gray-600 dark:text-gray-400">
                            Manage school events, workshops, and activities
                        </p>
                    </div>
                    <Link
                        href="/events/create"
                        className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200"
                    >
                        ➕ Create Event
                    </Link>
                </div>

                {/* Events Grid */}
                <div className="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                    {events.data.length > 0 ? (
                        events.data.map((event) => {
                            const startDate = formatDate(event.start_datetime);
                            
                            return (
                                <div key={event.id} className="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                                    <div className="p-6">
                                        <div className="flex items-start justify-between mb-3">
                                            <div className="flex items-center space-x-2">
                                                <span className="text-2xl">{getEventIcon(event.event_type)}</span>
                                                <span className={`px-2 py-1 text-xs font-medium rounded-full ${getStatusColor(event.status)}`}>
                                                    {event.status}
                                                </span>
                                            </div>
                                            {event.is_public && (
                                                <span className="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full dark:bg-blue-900/20 dark:text-blue-300">
                                                    Public
                                                </span>
                                            )}
                                        </div>
                                        
                                        <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                            {event.title}
                                        </h3>
                                        
                                        {event.description && (
                                            <p className="text-sm text-gray-600 dark:text-gray-400 mb-3 line-clamp-2">
                                                {event.description}
                                            </p>
                                        )}
                                        
                                        <div className="space-y-2 text-sm text-gray-500 dark:text-gray-400">
                                            <div className="flex items-center space-x-2">
                                                <span>📅</span>
                                                <span>{startDate.date} at {startDate.time}</span>
                                            </div>
                                            
                                            {event.location && (
                                                <div className="flex items-center space-x-2">
                                                    <span>📍</span>
                                                    <span>{event.location}</span>
                                                </div>
                                            )}
                                            
                                            <div className="flex items-center space-x-2">
                                                <span>👤</span>
                                                <span>By {event.creator.name}</span>
                                            </div>
                                            
                                            {event.max_participants && (
                                                <div className="flex items-center space-x-2">
                                                    <span>👥</span>
                                                    <span>
                                                        {event.registrations_count || 0} / {event.max_participants} participants
                                                    </span>
                                                </div>
                                            )}
                                            
                                            {event.registration_fee > 0 && (
                                                <div className="flex items-center space-x-2">
                                                    <span>💰</span>
                                                    <span>${event.registration_fee}</span>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                    
                                    <div className="px-6 py-3 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-600">
                                        <div className="flex justify-between items-center">
                                            <Link
                                                href={`/events/${event.id}`}
                                                className="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-medium text-sm"
                                            >
                                                View Details →
                                            </Link>
                                            
                                            {event.requires_registration && (
                                                <span className="text-xs text-gray-500 dark:text-gray-400">
                                                    Registration Required
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            );
                        })
                    ) : (
                        <div className="col-span-full">
                            <div className="text-center py-12">
                                <div className="text-6xl mb-4">📅</div>
                                <h3 className="text-lg font-medium text-gray-900 dark:text-white mb-2">
                                    No events found
                                </h3>
                                <p className="text-gray-500 dark:text-gray-400 mb-6">
                                    Get started by creating your first event.
                                </p>
                                <Link
                                    href="/events/create"
                                    className="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors duration-200"
                                >
                                    Create Event
                                </Link>
                            </div>
                        </div>
                    )}
                </div>

                {/* Pagination */}
                {events.meta.last_page > 1 && (
                    <div className="flex justify-center">
                        <nav className="flex items-center space-x-2">
                            {events.links.map((link, index) => (
                                <Link
                                    key={index}
                                    href={link.url || '#'}
                                    className={`px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-200 ${
                                        link.active
                                            ? 'bg-blue-600 text-white'
                                            : link.url
                                            ? 'bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700'
                                            : 'text-gray-400 cursor-not-allowed'
                                    }`}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ))}
                        </nav>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}