<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeTaskController;

Route::post('/create_task',[EmployeeTaskController::class, 'store']);
Route::get('/tasks',[EmployeeTaskController::class, 'index']);

