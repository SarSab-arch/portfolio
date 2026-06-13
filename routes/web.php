<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\MessageController;

// صفحة تسجيل الدخول
Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

// الصفحات العامة
Route::get('/', [App\Http\Controllers\PageController::class, 'home'])->name('home');
Route::get('/projects', [App\Http\Controllers\PageController::class, 'projects'])->name('projects');
Route::get('/project/{id}', function($id){
    $project = App\Models\Project::with('images')->findOrFail($id);
    return view('project-detail', compact('project'));
})->name('project.detail');
Route::get('/contact', [App\Http\Controllers\PageController::class, 'contact'])->name('contact');
Route::post('/contact', [App\Http\Controllers\PageController::class, 'sendMessage'])->name('contact.send');

// لوحة التحكم
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', function(){ return view('admin.dashboard'); })->name('admin.dashboard');
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
    Route::resource('/skills', SkillController::class);
    Route::resource('/projects', ProjectController::class);
    Route::get('/messages', [MessageController::class, 'index'])->name('admin.messages.index');
    Route::get('/messages/{id}', [MessageController::class, 'show'])->name('admin.messages.show');
    Route::delete('/messages/{id}', [MessageController::class, 'destroy'])->name('admin.messages.destroy');
});