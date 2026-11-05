<?php

use App\Http\Controllers\Academics\AcademicManagementController;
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

    Route::prefix('/staff/academics')
        ->name('staff.academics.')
        ->middleware('can:manage-academic-enrollment')
        ->group(function () {
            Route::get('/', [AcademicManagementController::class, 'index'])->name('index');
            Route::post('/sessions', [AcademicManagementController::class, 'storeSession'])->name('sessions.store');
            Route::put('/sessions/{academicSession}/current', [AcademicManagementController::class, 'setCurrentSession'])
                ->name('sessions.current');
            Route::post('/grades', [AcademicManagementController::class, 'storeGrade'])->name('grades.store');
            Route::post('/subjects', [AcademicManagementController::class, 'storeSubject'])->name('subjects.store');
            Route::post('/offerings', [AcademicManagementController::class, 'storeOffering'])->name('offerings.store');
            Route::post('/enrollments', [AcademicManagementController::class, 'storeEnrollment'])->name('enrollments.store');
            Route::put('/enrollments/{studentEnrollment}', [AcademicManagementController::class, 'correctEnrollment'])
                ->name('enrollments.correct');
        });

    Route::get('/student', StudentWorkspaceController::class)
        ->name('student.portal');
});

require __DIR__.'/settings.php';
