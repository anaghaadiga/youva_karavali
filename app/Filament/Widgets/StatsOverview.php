<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\UserSubscription;
use App\Models\OfflineSubscriber;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Above PUC Students', User::whereHas('roles', function($query) {
                $query->where('name', 'above_puc');
            })->count())
                ->description('UG & PG students')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('success'),

            Stat::make('Below PUC Students', User::whereHas('roles', function($query) {
                $query->where('name', 'below_puc');
            })->count())
                ->description('Class 8-12 students')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info'),

            // Stat::make('Total Subscribers', User::whereHas('roles', function($query) {
            //     $query->where('name', 'subscriber');
            // })->count())
            //     ->description('Online subscribers')
            //     ->descriptionIcon('heroicon-m-users')
            //     ->color('primary'),

            Stat::make('Active Online Subscriptions', UserSubscription::where('status', 'active')->where('refer_type','online')->count())
                ->description('E-paper')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('success'),

            Stat::make('Active Offline Subscriptions', UserSubscription::where('status', 'active')->where('refer_type','offline')->count())
                ->description('Direct Paper')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),

            // Stat::make('Physical Paper Subscribers', OfflineSubscriber::count())
            //     ->description('Offline subscribers')
            //     ->descriptionIcon('heroicon-m-document-text')
            //     ->color('warning'),

            // Stat::make('Total Revenue', '₹' . number_format(UserSubscription::where('razorpay_status', 'success')->sum('price')))
            //     ->description('From online subscriptions')
            //     ->descriptionIcon('heroicon-m-currency-rupee')
            //     ->color('success'),

            // Stat::make('Pending Payments', UserSubscription::where('razorpay_status', 'created')->count())
            //     ->description('Awaiting payment')
            //     ->descriptionIcon('heroicon-m-clock')
            //     ->color('warning'),
        ];
    }
}
