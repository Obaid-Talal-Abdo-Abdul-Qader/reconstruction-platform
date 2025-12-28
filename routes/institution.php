<?php

use App\Http\Controllers\Institution\InstitutionController;
use App\Http\Controllers\Institution\InstitutionProjectController;
use App\Http\Controllers\Institution\VolunteerController;

Route::get('/dashboard', [InstitutionController::class, 'dashboard'])->name('dashboard');

// المشاريع - استخدام InstitutionProjectController بدلاً من ProjectController
Route::resource('projects', InstitutionProjectController::class);
Route::post('projects/{project}/update-progress', [InstitutionProjectController::class, 'updateProgress'])->name('projects.update-progress');
Route::post('projects/{project}/upload-image', [InstitutionProjectController::class, 'uploadImage'])->name('projects.upload-image');
Route::delete('projects/{project}/image/{image}', [InstitutionProjectController::class, 'deleteImage'])->name('projects.delete-image');

// المتطوعون
Route::get('volunteers', [VolunteerController::class, 'index'])->name('volunteers.index');
Route::post('volunteers/{volunteer}/approve', [VolunteerController::class, 'approve'])->name('volunteers.approve');
Route::post('volunteers/{volunteer}/reject', [VolunteerController::class, 'reject'])->name('volunteers.reject');

// التقارير
Route::get('reports', [InstitutionController::class, 'reports'])->name('reports');
Route::post('reports/store', [InstitutionController::class, 'storeReport'])->name('reports.store');

// البروفايل
Route::get('profile', [InstitutionController::class, 'profile'])->name('profile');
Route::post('profile/update', [InstitutionController::class, 'updateProfile'])->name('profile.update');
