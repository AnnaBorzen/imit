<?php

namespace App\Providers;

use App\Models\Articl;
use App\Policies\ArticlPolicy;
use Illuminate\Http\Resources\Json\JsonResource;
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
        Gate::policy(Articl::class, ArticlPolicy::class);

        // Ресурсы отдаются без обёртки {"data": ...}: ChatBox.vue и Vue-компоненты
        // админки ждут плоский массив — тот же формат, что был у моделей напрямую.
        JsonResource::withoutWrapping();
    }
}
