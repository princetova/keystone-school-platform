<?php

use App\Http\Controllers\Admissions\AdmissionsInterestController;
use App\Http\Controllers\Admissions\ApplicantAccountController;
use App\Http\Controllers\Student\StudentActivationAdministrationController;
use App\Http\Controllers\Student\StudentActivationController;
use App\Http\Controllers\Student\StudentWorkspaceController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/student/activate/{token}', [StudentActivationController::class, 'show'])
        ->name('student.activation.show');
    Route::post('/student/activate/{token}', [StudentActivationController::class, 'activate'])
        ->name('student.activation.activate');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::get('/admissions/account', ApplicantAccountController::class)
        ->name('admissions.account');
    Route::get('/admissions/interest', [AdmissionsInterestController::class, 'show'])
        ->name('admissions.interest.show');
    Route::post('/admissions/interest/draft', [AdmissionsInterestController::class, 'saveDraft'])
        ->name('admissions.interest.draft');
    Route::post('/admissions/interest/submit', [AdmissionsInterestController::class, 'submit'])
        ->name('admissions.interest.submit');

    Route::get('/staff/student-activations', [StudentActivationAdministrationController::class, 'index'])
        ->name('staff.student-activations.index');
    Route::post('/staff/student-activations', [StudentActivationAdministrationController::class, 'store'])
        ->name('staff.student-activations.store');

    Route::get('/student', StudentWorkspaceController::class)
        ->name('student.portal');
});

require __DIR__.'/settings.php';
