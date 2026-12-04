<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClassAccessController;
use App\Http\Controllers\GoalController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/turmas/solicitar', [ClassAccessController::class, 'create'])->name('classes.register');
Route::post('/turmas/solicitar', [ClassAccessController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('classes.register.store');
Route::get('/turmas/entrar', [ClassAccessController::class, 'loginForm'])->name('classes.login');
Route::post('/turmas/entrar', [ClassAccessController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('classes.login.store');
Route::middleware('class.auth')->group(function () {
    Route::get('/turma', [ClassAccessController::class, 'home'])->name('classes.home');
    Route::put('/turma/metas', [ClassAccessController::class, 'updateGoals'])->name('classes.goals.update');
    Route::post('/turmas/sair', [ClassAccessController::class, 'logout'])->name('classes.logout');
});

Route::get('/admin/entrar', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/entrar', [AdminController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');
Route::middleware('admin.auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/solicitacoes', [AdminController::class, 'requests'])->name('requests');
    Route::post('/solicitacoes/{classAccess}/aprovar', [AdminController::class, 'approve'])->name('requests.approve');
    Route::get('/turmas', [AdminController::class, 'classes'])->name('classes');
    Route::post('/turmas', [AdminController::class, 'storeClass'])->name('classes.store');
    Route::get('/turmas/{classOption}/editar', [AdminController::class, 'editClass'])->name('classes.edit');
    Route::put('/turmas/{classOption}', [AdminController::class, 'updateClass'])->name('classes.update');
    Route::delete('/turmas/{classOption}', [AdminController::class, 'deleteClass'])->name('classes.destroy');
    Route::get('/metas', [GoalController::class, 'index'])->name('goals.index');
    Route::get('/metas/criar', [GoalController::class, 'create'])->name('goals.create');
    Route::post('/metas', [GoalController::class, 'store'])->name('goals.store');
    Route::get('/metas/{goal}/editar', [GoalController::class, 'edit'])->name('goals.edit');
    Route::put('/metas/{goal}', [GoalController::class, 'update'])->name('goals.update');
    Route::delete('/metas/{goal}', [GoalController::class, 'destroy'])->name('goals.destroy');
    Route::post('/sair', [AdminController::class, 'logout'])->name('logout');
});
