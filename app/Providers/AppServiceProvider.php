<?php

namespace App\Providers;

use App\Models\Ticket;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view): void {
            $user = auth()->user();
            $urgentTickets = Ticket::where('priority', 'urgent')
                ->whereNotIn('status', ['resolved', 'closed'])
                ->when($user->hasRole('agent'), fn ($query) => $query->where('assigned_agent_id', $user->id))
                ->when($user->hasRole('client'), fn ($query) => $query->where('requester_id', $user->id))
                ->count();

            $view->with('urgentAlertCount', $urgentTickets);
        });
    }
}
