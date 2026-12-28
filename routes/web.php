<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::livewire('/projects', 'pages::projects.index')->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::view('/under-construction', 'construction');

if (app()->environment('local')) {
    // Preview of the email sent by the contact form.
    Route::get('/mail', fn () => new ContactMessage('Ama', 'ama@example.com', 'I would like to discuss a website for my company.'));
}
