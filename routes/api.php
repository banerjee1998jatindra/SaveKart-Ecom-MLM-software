<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CallbackController;

Route::get('a1topup/callback', [CallbackController::class, 'handle']);