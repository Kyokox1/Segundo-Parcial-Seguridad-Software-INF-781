<?php

namespace App\Providers;

use App\Models\Movement;
use App\Policies\MovementPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Registro de policy — Gate la usa automáticamente con can()
        Gate::policy(Movement::class, MovementPolicy::class);
    }
}