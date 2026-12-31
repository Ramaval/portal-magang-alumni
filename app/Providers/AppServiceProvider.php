<?php

namespace App\Providers;

use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::define('manage-lowongan', function (User $user, ?Lowongan $lowongan = null): bool {
            if ($lowongan !== null) {
                return $lowongan->bisaDikelolaOleh($user);
            }

            return in_array($user->role, ['admin', 'perusahaan'], true);
        });
    }
}
