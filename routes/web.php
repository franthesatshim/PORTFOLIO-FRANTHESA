<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProjectController;
use App\Models\Project;

// Route pour afficher la page d'accueil
Route::get('/', function () {
    $projects = Project::all();
    return view('index', compact('projects'));
})->name('home');

// Route pour soumet un message de contact 
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Routes pour voir les messages reçus
Route::get('/messages', [ContactController::class, 'index'])->name('messages.index');

// Routes pour la liste des projets 
Route::resource('projects', ProjectController::class);
