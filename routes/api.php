<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\ApiController;

Route::get('/sync_send', [ApiController::class, 'sync_send'])->name('send_sync');
Route::get('/sync_receive/{data}', [ApiController::class, 'sync_receive'])->name('receive_sync');