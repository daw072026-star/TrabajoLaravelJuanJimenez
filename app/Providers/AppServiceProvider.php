<?php

namespace App\Providers;

use App\Models\Peticione;
use App\Policies\PeticionePolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Peticione::class => PeticionePolicy::class,
    ];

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
        // La paginación (anterior / siguiente) se dibuja con Bootstrap en vez de Tailwind
        Paginator::useBootstrapFive();

        // Registra las policies de $policies (en Laravel 12 AppServiceProvider no lo hace solo)
        foreach ($this->policies as $modelo => $policy) {
            Gate::policy($modelo, $policy);
        }
    }
}
