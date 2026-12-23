<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\NewsletterController;
use Illuminate\Support\Facades\Route;

Route::post('/contact', [ContactController::class, 'store']);
Route::post('/subscribe', [NewsletterController::class, 'subscribe']);
