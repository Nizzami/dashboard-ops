
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KalenderController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('agenda', AgendaController::class);
Route::post('/agenda/{agenda}/selesai', [
    App\Http\Controllers\AgendaController::class,
    'selesai'
])->name('agenda.selesai');
Route::get('/kalender', [KalenderController::class, 'index'])
    ->name('kalender.index');
