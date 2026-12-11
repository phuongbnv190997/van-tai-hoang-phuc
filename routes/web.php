<?php

use App\Http\Controllers\Admin\ProjectCrudController;
use App\Http\Controllers\Admin\QuoteCrudController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebsiteController::class, 'index'])->name('home');
Route::get('/du-an/{project}', [WebsiteController::class, 'projectDetail'])->name('projects.show');
Route::post('/bao-gia', [WebsiteController::class, 'storeQuote'])->name('quotes.store');

Route::prefix('quan-tri')->name('admin.')->group(function () {
    Route::redirect('/', '/quan-tri/du-an');

    Route::resource('du-an', ProjectCrudController::class)
        ->parameters(['du-an' => 'project'])
        ->names('projects');

    Route::get('bao-gia', [QuoteCrudController::class, 'index'])->name('quotes.index');
    Route::patch('bao-gia/{quote}', [QuoteCrudController::class, 'update'])->name('quotes.update');
    Route::delete('bao-gia/{quote}', [QuoteCrudController::class, 'destroy'])->name('quotes.destroy');
});