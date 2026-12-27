<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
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
        // On serverless runtimes (Vercel), ensure schema is migrated on first request
        // when DATABASE_URL is only injected at runtime.
        if (
            config('database.default') === 'pgsql'
            && !app()->runningInConsole()
            && !file_exists('/tmp/db_migrated.flag')
        ) {
            try {
                if (!Schema::hasTable('users') || !Schema::hasTable('queue_histories')) {
                    Artisan::call('migrate', ['--force' => true]);
                }
                @file_put_contents('/tmp/db_migrated.flag', '1');
            } catch (\Throwable $e) {
                error_log('DB_INIT_ERR: ' . $e->getMessage());
            }
        }
    }
}
