<?php

use App\Http\Controllers\Admin\ImportPertanyaanController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OpdController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PeriodController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\PertanyaanController;
use Illuminate\Support\Facades\Route;


// Public routes
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'index'])->name('home');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

// Auth routes
Route::middleware(['auth'])->group(function () {
  
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('role:Super Admin,Admin,Supervisor');
    Route::get('/user/dashboard', [DashboardController::class, 'user_dashboard'])
        ->name('user-dashboard')
        ->middleware('role:User');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Routes yang bisa diakses Admin dan Super Admin
    Route::middleware(['role:Super Admin,Admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('opds', OpdController::class);
        Route::resource('periods', PeriodController::class);
    });

    Route::middleware(['role:Super Admin,Admin,Supervisor'])->group(function () {
        Route::resource('assessments', AssessmentController::class);
        Route::put('/assessments/{assessment}/score', [AssessmentController::class, 'updateScore'])
            ->name('assessments.updateScore');
        Route::put('/assessments/user/{user}/status', [AssessmentController::class, 'updateStatus'])->name('assessments.updateStatus');
        Route::get('/admin/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuanadmin');
        Route::post('/set-validation', [AdminPengajuanController::class, 'validate'])->name('savevalidasiadmin');

        Route::resource('/admin/pertanyaan', PertanyaanController::class)->except('create, show, edit');
        Route::post("/admin/pertanyaan/import", ImportPertanyaanController::class)->name('pertanyaan.import');

        Route::get('/pengajuan/{id}/questions', [QuestionController::class, 'getQuestionsByPengajuan'])->name('getQuestionsBypengajuan');
        Route::post('/pengajuan/{id}/questions', [QuestionController::class, 'storeByPengajuan'])->name('questions.storebypengajuan');
        Route::put('/pengajuan/{pengajuan_id}/questions/{question_id}', [QuestionController::class, 'updateByPengajuan'])->name('questions.updatebypengajuan');
        Route::delete('/pengajuan/{pengajuan_id}/questions/{question_id}', [QuestionController::class, 'destroyByPengajuan'])->name('questions.destroybypengajuan');
    });

    // Routes yang bisa diakses User dan Super Admin
    Route::middleware(['role:Super Admin,User'])->group(function () {
        Route::resource('pengajuan', PengajuanController::class);
        
        // Q&A Routes
        Route::get('/answers', [AnswerController::class, 'index'])->name('answers.index');
        Route::post('/answers/save-draft', [AnswerController::class, 'saveDraft'])->name('answers.saveDraft');
        Route::post('/answers/submit', [AnswerController::class, 'submitFinal'])->name('answers.submit');
    });
});
