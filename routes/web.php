<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScoreController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
/*
#Route::get('/', function () {
#    return view('welcome');
#});
#
*/
Route::get('/', [ScoreController::class, 'index'])->name('scores.index');
Route::get('/scores', [ScoreController::class, 'index'])->name('scores.index');

// RESTful 路由
Route::post('/students', [ScoreController::class, 'store'])->name('students.store');
Route::put('/students/{id}', [ScoreController::class, 'update'])->name('students.update');
Route::delete('/students/{id}', [ScoreController::class, 'destroy'])->name('students.destroy');
