<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/employees-data', [EmployeeController::class, 'index']);
Route::get('/employee-data/{id}', [EmployeeController::class, 'showView']);

//  add , edit , delete 
Route::post('/employees-data', [EmployeeController::class, 'store']);
Route::put('/employees-data/{id}', [EmployeeController::class, 'update']);
Route::delete('/employees-data/{id}', [EmployeeController::class, 'destroy']);


Route::get('{any?}', function () {
    return view('application');
})->where('any', '.*');
