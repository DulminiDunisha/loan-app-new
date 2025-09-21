<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\LoanController;


Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('/loan/application/view', [LoanController::class, 'view_loan_application'])
->name('loan.application.view');

Route::get('/loan/details/view', [LoanController::class, 'search'])
->name('loan.details.view');

Route::get('/loan/search', [LoanController::class, 'search'])->name('loan.search');


Route::post('/loan/application/save', [LoanController::class, 'save_application'])
->name('loan.application.save');

Route::middleware(['auth'])->group(function () {
    
    Route::get('/applications/view', [LoanController::class, 'view_applications_table'])
        ->name('applications.view');

    Route::get('/dashboard', function () {
        return redirect()->route('applications.view');
        })
        ->name('dashboard');

    Route::get('/edit/application/{id}', [LoanController::class, 'edit_application'])
        ->name('edit.application');

    Route::post('/update/application/{id}', [LoanController::class, 'update_application'])
        ->name('application.update');

    Route::post('/delete/application/{id}', [LoanController::class, 'delete_application'])
        ->name('delete.application');

    // routes/web.php
Route::post('/approve/application/{id}', [LoanController::class, 'approve_application'])
    ->name('approve.application');

Route::post('/reject/application/{id}', [LoanController::class, 'reject_application'])
    ->name('reject.application');

        
    
});


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
