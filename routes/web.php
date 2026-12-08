<?php
use Illuminate\\Support\\Facades\\Route;
use App\\Http\\Controllers\\InventoryController;

Route::get('/', [InventoryController::class, 'index']);
Route::get('/summary', [InventoryController::class, 'summary']);
