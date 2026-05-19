<?php

use App\Domain\Notification\Presentation\API\Controllers\SendNotificationController;
use App\Http\Controllers\Notification\GetNotificationStatusController;
use Illuminate\Support\Facades\Route;

Route::post('notifications/send', SendNotificationController::class);
Route::get('notifications/{recipientId}', GetNotificationStatusController::class);
