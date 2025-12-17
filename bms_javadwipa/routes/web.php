<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\SelectionController;

// ROOT - Redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Login Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/select-building', [SelectionController::class, 'showBuildingSelection'])
        ->name('selection.buildings'); 
    Route::post('/select-building', [SelectionController::class, 'storeSelection'])
        ->name('selection.store');

    Route::get('/buildings', [BuildingController::class, 'index'])
        ->name('buildings.index');
    
    // Subsystems Routes
    Route::prefix('/subsystems')->name('subsystems.')->group(function () {
        Route::get('/lighting', function () {
            return view('subsystems.lighting');
        })->name('lighting');
        
        Route::get('/energy', function () {
            return view('subsystems.energy');
        })->name('energy');
        
        Route::get('/hvac', function () {
            return view('subsystems.hvac');
        })->name('hvac');
    });

    // Master Data Route
    Route::get('/master-data', function () {
        return view('master-data');
    })->name('master-data');

    // Report Analysis Route
    Route::get('/report-analysis', function () {
        return view('report-analysis');
    })->name('report-analysis');
});
