<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\PersonnelController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\DashboardController;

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
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
Route::get('/files', [PersonnelController::class, 'exportPdf']);
Route::middleware(['auth'])->group(function () {
    Route::get('/personnel/export-excel', [PersonnelController::class, 'exportExcel'])->name('personnel.export.excel');
Route::get('/personnel/export-pdf', [PersonnelController::class, 'exportPDF'])->name('personnel.export.pdf');
    Route::resource('/personnel', PersonnelController::class);
    Route::get('/personnel/export-excel', [PersonnelController::class, 'exportExcel'])->name('personnel.export.excel');
    Route::get('/personnel/export-excel', [PersonnelController::class, 'exportExcel'])->name('personnel.export.excel');
    Route::get('/export-pdf', [ExportController::class, 'exportPDF'])->name('personnel.export');
    Route::get('/files', [PersonnelController::class, 'exportPdf'])->name('personnel.export.pdf');
    Route::get('/personnel/export/csv', [App\Http\Controllers\PersonnelController::class, 'exportCsv'])->name('personnel.exportCsv');
});
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/', function () {
    return redirect('/dashboard');
});



require __DIR__.'/auth.php';
