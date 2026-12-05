<?php

namespace App\Providers;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale(config('app.locale', 'id'));

        // Jumlah laporan baru (status Diajukan) untuk badge di sidebar admin & petugas.
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $view->with('pendingCount', $user && ! $user->isPelapor()
                ? Complaint::where('status', ComplaintStatus::Diajukan->value)->count()
                : 0);
        });
    }
}
