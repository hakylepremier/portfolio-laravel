<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PreviewController;
use App\Http\Controllers\ProjectController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::livewire('/projects', 'pages::projects.index')->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// Shown inside the admin panel.
Route::middleware(EnsureUserIsAdmin::class)->prefix('preview')->name('preview.')->group(function () {
    Route::get('/drawings/{drawing}', [PreviewController::class, 'drawing'])->name('drawing');
    Route::get('/projects/{key}', [PreviewController::class, 'project'])->name('project');
    Route::get('/homepage/{key}', [PreviewController::class, 'homepage'])->name('homepage');
});

if (app()->environment('local')) {
    // Preview of the email sent by the contact form.
    Route::get('/mail', fn () => new ContactMessage('Ama', 'ama@example.com', 'I would like to discuss a website for my company.'));
}
