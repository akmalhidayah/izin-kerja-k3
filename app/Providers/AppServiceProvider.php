<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        // Daftarkan komponen Blade untuk <x-admin-layout>
        Blade::component('layouts.admin', 'admin-layout');
         Schema::defaultStringLength(191);

        // Standar kompleksitas password (minimal 8 karakter, huruf besar & kecil, angka, simbol)
        Password::defaults(function () {
            return Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols();
        });

        // ⬇️ Tambahkan ini: Share Carbon ke seluruh view Blade
        Blade::directive('carbon', function ($expression) {
            return "<?php echo \\Carbon\\Carbon::parse($expression); ?>";
        });
    }
}
