<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AnnouncementController;

Route::get('/', function () {
	return view('welcome');
});

Route::get('/dashboard', function () {
	return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
	Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
	Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
	Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

	Route::resource('students', StudentController::class);
	Route::resource('teachers', TeacherController::class);
	Route::resource('classes', ClassRoomController::class);
	Route::resource('subjects', SubjectController::class);
	Route::resource('grades', GradeController::class);
	Route::resource('schedules', ScheduleController::class);
	Route::resource('announcements', AnnouncementController::class)->only(['index','show']);
});

// Role-based dashboards (simple route examples)
Route::middleware(['auth', 'role:Admin'])->group(function () {
	Route::resource('announcements', AnnouncementController::class)->except(['index','show']);
});

require __DIR__.'/auth.php';
