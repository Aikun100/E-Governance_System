import AppLayout from '@/layouts/app-layout';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/react';
import { ChartBar, User, ClipboardList } from 'lucide-react'; // Example icons

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

export default function Dashboard() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-6">
                {/* Top Stats Cards */}
                <div className="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div className="flex items-center gap-4 rounded-xl border border-sidebar-border/70 bg-gradient-to-br from-indigo-50 to-indigo-100 p-4 shadow-sm transition hover:shadow-lg dark:from-indigo-900 dark:to-indigo-800 dark:border-sidebar-border">
                        <User className="h-10 w-10 text-indigo-600 dark:text-indigo-400" />
                        <div>
                            <p className="text-sm font-medium text-gray-500 dark:text-gray-300">Users</p>
                            <p className="text-2xl font-bold text-gray-900 dark:text-white">1,254</p>
                        </div>
                    </div>

                    <div className="flex items-center gap-4 rounded-xl border border-sidebar-border/70 bg-gradient-to-br from-green-50 to-green-100 p-4 shadow-sm transition hover:shadow-lg dark:from-green-900 dark:to-green-800 dark:border-sidebar-border">
                        <ClipboardList className="h-10 w-10 text-green-600 dark:text-green-400" />
                        <div>
                            <p className="text-sm font-medium text-gray-500 dark:text-gray-300">Orders</p>
                            <p className="text-2xl font-bold text-gray-900 dark:text-white">382</p>
                        </div>
                    </div>

                    <div className="flex items-center gap-4 rounded-xl border border-sidebar-border/70 bg-gradient-to-br from-purple-50 to-purple-100 p-4 shadow-sm transition hover:shadow-lg dark:from-purple-900 dark:to-purple-800 dark:border-sidebar-border">
                        <ChartBar className="h-10 w-10 text-purple-600 dark:text-purple-400" />
                        <div>
                            <p className="text-sm font-medium text-gray-500 dark:text-gray-300">Revenue</p>
                            <p className="text-2xl font-bold text-gray-900 dark:text-white">$12,430</p>
                        </div>
                    </div>
                </div>

                {/* Main Chart / Content Area */}
                <div className="relative flex-1 overflow-hidden rounded-xl border border-sidebar-border/70 bg-white p-6 shadow-sm transition hover:shadow-lg dark:bg-gray-900 dark:border-sidebar-border">
                    <p className="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-200">
                        Sales Overview
                    </p>
                    <div className="h-96 w-full rounded-xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-400 dark:text-gray-500">
                        {/* Replace with Chart.js / Recharts / ApexCharts */}
                        Chart Placeholder
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
