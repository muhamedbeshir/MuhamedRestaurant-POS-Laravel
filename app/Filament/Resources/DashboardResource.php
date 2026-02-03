<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DashboardResource\Pages;
use Filament\Pages\Dashboard as BaseDashboard;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class Dashboard extends BaseDashboard
{
    protected static string $view = 'filament.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            // Total Revenue
            \Filament\Widgets\StatsOverviewWidget::make()
                ->title(__('إجمالي الإيرادات'))
                ->description(Order::where('payment_status', 'paid')->sum('total') ?? 0)
                ->description(__('ج.م')),

            // Total Orders
            \Filament\Widgets\StatsOverviewWidget::make()
                ->title(__('إجمالي الطلبات'))
                ->description(Order::count())
                ->description(__('طلبات')),

            // Total Customers
            \Filament\Widgets\StatsOverviewWidget::make()
                ->title(__('إجمالي العملاء'))
                ->description(Customer::count())
                ->description(__('عملاء')),

            // Revenue Today
            \Filament\Widgets\StatsOverviewWidget::make()
                ->title(__('إيرادات اليوم'))
                ->description(Order::whereDate('created_at', today())->where('payment_status', 'paid')->sum('total') ?? 0)
                ->description(__('ج.م')),

            // Pending Orders
            \Filament\Widgets\StatsOverviewWidget::make()
                ->title(__('طلبات قيد الانتظار'))
                ->description(Order::where('status', 'pending')->count())
                ->description(__('طلبات')),

            // Preparing Orders
            \Filament\Widgets\StatsOverviewWidget::make()
                ->title(__('طلبات جاري التحضير'))
                ->description(Order::where('status', 'preparing')->count())
                ->description(__('طلبات')),

            // Ready Orders
            \Filament\Widgets\StatsOverviewWidget::make()
                ->title(__('طلبات جاهزة'))
                ->description(Order::where('status', 'ready')->count())
                ->description(__('طلبات')),
        ];
    }

    public function getColumns(): int | string
    {
        return 1;
    }
}
