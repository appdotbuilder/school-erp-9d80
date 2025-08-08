import { AppContent } from '@/components/app-content';
import { AppHeader } from '@/components/app-header';
import { AppShell } from '@/components/app-shell';
import { type BreadcrumbItem } from '@/types';
import * as React from 'react';

interface AppLayoutProps {
    children: React.ReactNode;
    breadcrumbs?: BreadcrumbItem[];
    variant?: 'header' | 'sidebar';
}

export default function AppLayout({ children, breadcrumbs, variant = 'header' }: AppLayoutProps) {
    return (
        <AppShell variant={variant}>
            <AppHeader breadcrumbs={breadcrumbs} />
            <AppContent variant={variant} className="p-4">
                {children}
            </AppContent>
        </AppShell>
    );
}