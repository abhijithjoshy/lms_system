<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
     if(auth()->user()->role_id == 1){
            return redirect('admin/dashboard');
        }elseif(auth()->user()->role_id == 2){
            return redirect('student/dashboard');
        }
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('student/dashboard', [StudentController::class, 'index'])->name('student.dashboard');  
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');  
    Route::get('courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('courses/{id}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::get('courses/enrolled', [CourseController::class, 'enrolledCourses'])->name('courses.enrolledCourses');
    Route::resource('courses', CourseController::class);
});

require __DIR__.'/auth.php';
