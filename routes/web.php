<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecordController;

Route::get('/', function () {
    return redirect()->route('records.index');
});

Route::resource('records', RecordController::class);    