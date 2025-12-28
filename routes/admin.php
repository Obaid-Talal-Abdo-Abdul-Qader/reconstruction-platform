<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\UserController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// إدارة المستخدمين
Route::resource('users', UserController::class);

// إدارة المشاريع
Route::resource('projects', AdminProjectController::class);
Route::post('projects/{id}/approve', [AdminProjectController::class, 'approve'])->name('projects.approve');
Route::post('projects/{id}/reject', [AdminProjectController::class, 'reject'])->name('projects.reject');

// التقارير
Route::get('reports', [DashboardController::class, 'reports'])->name('reports');
Route::get('statistics', [DashboardController::class, 'statistics'])->name('statistics');
