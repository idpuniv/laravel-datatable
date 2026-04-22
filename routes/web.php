<?php

use Illuminate\Support\Facades\Route;

Route::get('packages/datatable', function () {
    dd('package datatable inited');
});

Route::get('datatable', [App\Http\Controllers\DatatableController::class, 'index'])->name('datatable.index');