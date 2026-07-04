<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\TimeSlotController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\SchedulerController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('login')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Master Data
    Route::resource('courses', CourseController::class);
    Route::resource('lecturers', LecturerController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('classes', ClassRoomController::class);
    Route::resource('timeslots', TimeSlotController::class);
    Route::resource('assignments', AssignmentController::class);

    // Scheduler
    Route::resource('scheduler', SchedulerController::class)->except([
        'store'
    ]);

    Route::post('/scheduler/generate',
        [SchedulerController::class, 'generate'])
        ->name('scheduler.generate');

    Route::delete('/scheduler/reset',
        [SchedulerController::class, 'reset'])
        ->name('scheduler.reset');

    // Report
    Route::get('/reports/pdf',
        [ReportController::class, 'pdf'])
        ->name('reports.pdf');

    Route::get('/reports/excel',
        [ReportController::class, 'excel'])
        ->name('reports.excel');

});
