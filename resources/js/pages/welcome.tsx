import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;

    const features = [
        {
            icon: '👥',
            title: 'User Management',
            description: 'Comprehensive role-based access for Students, Teachers, Parents, and Administrators'
        },
        {
            icon: '📚',
            title: 'Student Records',
            description: 'Complete student profiles with academic, medical, and family information'
        },
        {
            icon: '🎉',
            title: 'Event Management',
            description: 'Organize school events with QR attendance tracking and public registration'
        },
        {
            icon: '👨‍🏫',
            title: 'Staff Management',
            description: 'Teacher profiles with qualifications, subjects, and employment tracking'
        },
        {
            icon: '🏠',
            title: 'Family Portal',
            description: 'Connect families with multiple children and manage parent-school communication'
        },
        {
            icon: '📊',
            title: 'Analytics & Reports',
            description: 'Comprehensive reporting with Excel/PDF export capabilities'
        },
        {
            icon: '🔐',
            title: 'Security & Audit',
            description: 'Advanced security with 2FA, audit trails, and role-based permissions'
        },
        {
            icon: '💰',
            title: 'Billing & CRM',
            description: 'Integrated billing system with omnichannel notifications and CRM features'
        }
    ];

    const stats = [
        { label: 'Active Users', value: '1,200+' },
        { label: 'Events Managed', value: '150+' },
        { label: 'Reports Generated', value: '500+' },
        { label: 'Satisfaction Rate', value: '98%' }
    ];

    return (
        <>
            <Head title="School ERP System">
                <link rel="preconnect" href="https://fonts.bunny.net" />
                <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
            </Head>
            
            <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800">
                {/* Navigation */}
                <nav className="bg-white/80 backdrop-blur-sm border-b border-gray-200 dark:bg-gray-900/80 dark:border-gray-700">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between items-center h-16">
                            <div className="flex items-center space-x-3">
                                <div className="w-10 h-10 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center">
                                    <span className="text-white font-bold text-lg">🏫</span>
                                </div>
                                <div>
                                    <h1 className="text-xl font-bold text-gray-900 dark:text-white">EduManage</h1>
                                    <p className="text-sm text-gray-500 dark:text-gray-400">School ERP System</p>
                                </div>
                            </div>
                            
                            <div className="flex items-center space-x-4">
                                {auth.user ? (
                                    <Link
                                        href={route('dashboard')}
                                        className="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors duration-200"
                                    >
                                        Dashboard
                                    </Link>
                                ) : (
                                    <div className="flex items-center space-x-3">
                                        <Link
                                            href={route('login')}
                                            className="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white font-medium transition-colors duration-200"
                                        >
                                            Sign In
                                        </Link>
                                        <Link
                                            href={route('register')}
                                            className="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors duration-200 shadow-lg hover:shadow-xl"
                                        >
                                            Get Started
                                        </Link>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </nav>

                {/* Hero Section */}
                <div className="relative overflow-hidden">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
                        <div className="text-center">
                            <h1 className="text-4xl lg:text-6xl font-bold text-gray-900 dark:text-white mb-6">
                                🏫 Complete School
                                <span className="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600"> ERP Solution</span>
                            </h1>
                            <p className="text-xl text-gray-600 dark:text-gray-300 mb-8 max-w-3xl mx-auto">
                                Streamline your educational institution with our comprehensive management system. 
                                From student records to event management, everything in one powerful platform.
                            </p>
                            
                            <div className="flex flex-col sm:flex-row gap-4 justify-center mb-16">
                                {!auth.user ? (
                                    <>
                                        <Link
                                            href={route('register')}
                                            className="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
                                        >
                                            🚀 Start Free Trial
                                        </Link>
                                        <Link
                                            href={route('public.events')}
                                            className="bg-white hover:bg-gray-50 text-gray-900 px-8 py-4 rounded-xl font-semibold text-lg border border-gray-200 shadow-lg hover:shadow-xl transition-all duration-300 dark:bg-gray-800 dark:text-white dark:border-gray-700 dark:hover:bg-gray-700"
                                        >
                                            📅 View Public Events
                                        </Link>
                                    </>
                                ) : (
                                    <Link
                                        href={route('dashboard')}
                                        className="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
                                    >
                                        🏠 Go to Dashboard
                                    </Link>
                                )}
                            </div>

                            {/* Stats */}
                            <div className="grid grid-cols-2 lg:grid-cols-4 gap-8 max-w-4xl mx-auto">
                                {stats.map((stat, index) => (
                                    <div key={index} className="text-center">
                                        <div className="text-3xl font-bold text-blue-600 dark:text-blue-400">{stat.value}</div>
                                        <div className="text-gray-600 dark:text-gray-400 mt-1">{stat.label}</div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Features Section */}
                <div className="bg-white dark:bg-gray-900">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                        <div className="text-center mb-16">
                            <h2 className="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                                ✨ Powerful Features for Modern Schools
                            </h2>
                            <p className="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                                Everything you need to manage your educational institution efficiently and effectively.
                            </p>
                        </div>
                        
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                            {features.map((feature, index) => (
                                <div key={index} className="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 p-6 rounded-xl hover:shadow-lg transition-all duration-300 border border-gray-200 dark:border-gray-600">
                                    <div className="text-4xl mb-4">{feature.icon}</div>
                                    <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-2">{feature.title}</h3>
                                    <p className="text-gray-600 dark:text-gray-300 text-sm">{feature.description}</p>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                {/* CTA Section */}
                <div className="bg-gradient-to-r from-blue-600 to-indigo-600">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                        <div className="text-center">
                            <h2 className="text-3xl lg:text-4xl font-bold text-white mb-4">
                                🎓 Ready to Transform Your School?
                            </h2>
                            <p className="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                                Join thousands of educational institutions already using our platform to streamline their operations.
                            </p>
                            
                            {!auth.user && (
                                <div className="flex flex-col sm:flex-row gap-4 justify-center">
                                    <Link
                                        href={route('register')}
                                        className="bg-white hover:bg-gray-100 text-blue-600 px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl transition-all duration-300"
                                    >
                                        🚀 Get Started Now
                                    </Link>
                                    <Link
                                        href={route('login')}
                                        className="border-2 border-white hover:bg-white hover:text-blue-600 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-300"
                                    >
                                        💼 Sign In
                                    </Link>
                                </div>
                            )}
                        </div>
                    </div>
                </div>

                {/* Footer */}
                <footer className="bg-gray-900 dark:bg-gray-950">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                        <div className="text-center">
                            <p className="text-gray-400">
                                Built with ❤️ for educational excellence by{" "}
                                <a 
                                    href="https://app.build" 
                                    target="_blank" 
                                    className="font-medium text-blue-400 hover:text-blue-300 transition-colors duration-200"
                                >
                                    EduManage Team
                                </a>
                            </p>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}