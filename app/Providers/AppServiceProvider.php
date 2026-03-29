<?php

namespace App\Providers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrap();
        View::composer('admin.partials.navbar', function($view){
     $pendingRegistrations = EventRegistration::where('status', 'pending')->get();
        $pendingEvents = Event::where('status','pending')->get();
        $view->with([
            'pendingRegistrations' => $pendingRegistrations,
            'pendingEvents' => $pendingEvents
        ]);
        });
        View::composer('admin.partials.dashboard',function($view){
            $countPendingApprovals = Event::where('status','pending')->count();
            $countRejectedApprovals = Event::where('status','rejected')->count();
            $countApprovedApprovals = Event::where('status','approved')->count();
            $countTotalEvents = Event::all()->count();
            $recentEvents = Event::with('category') ->take(5)->get();
            $view->with([
                'countPending' => $countPendingApprovals,
                'countRejected' => $countRejectedApprovals,
                'countApproved' => $countApprovedApprovals,
                'countTotal' => $countTotalEvents,
                'recentEvents' => $recentEvents
            ]);
        });
    }
}
