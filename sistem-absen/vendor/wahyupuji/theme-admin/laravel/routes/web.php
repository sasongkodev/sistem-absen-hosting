<?php

use Illuminate\Support\Facades\Route;

$prefix = trim((string) config('theme-admin.prefix', ''), '/');
$middleware = config('theme-admin.middleware', ['web']);

Route::prefix($prefix)
    ->middleware($middleware)
    ->group(function (): void {
        Route::view('/', 'theme-admin::app')->name('theme-admin.home');

        // Catch-all SPA untuk seluruh rute React (kecuali /api/* dan file statis).
        Route::view('/{any}', 'theme-admin::app')
            ->where('any', '^(?!api(?:/|$)|vendor(?:/|$)|storage(?:/|$)).*')
            ->name('theme-admin.spa');
    });
