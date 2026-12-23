<?php

use App\Http\Controllers\Painter\PainterController;

Route::prefix('painter')
    ->name('painter.')
    ->group(function () {
        Route::get('/{productCode}', [PainterController::class, 'show'])
            ->name('show');
    });