<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QueueController;

Route::get('/queues', [QueueController::class, 'index']);
