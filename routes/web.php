<?php

use App\Http\Controllers\ConferenceController;
use App\Http\Controllers\ConferencierController;
use App\Http\Controllers\FormInscritController;
use App\Http\Controllers\FormSponsorController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\SponsorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('accueil');
});

Route::get('/comites', function () {
    return view('comites');
});

Route::get('/sponsor', function () {
    return view('sponsor');
});

Route::get('/sessions', function () {
    return view('sessions');
});

Route::get('/poster', function () {
    return view('poster');
});


Route::get('/inscription', function () {
    return view('inscription');
});

Route::get('/conferencier', function () {
    return view('conferencier');
});

Route::get('/intervenants', function () {
    return view('intervenants');
});

Route::get('/organisateurs', function () {
    return view('organisateurs');
});

Route::get('/partenaires', function () {
    return view('partenaires');
});

Route::get('/concours', function () {
    return view('concours');
});

Route::get('/manifeste', function () {
    return view('manifeste');
});

Route::get('/confirmation', function () {
    return view('confirmation');
})->name('confirmation');

Route::get('/apropos', function () {
    return view('apropos');
});

Route::get('/confirmationSponsoring', function () {
    return view('confirmationSponsoring');
})->name('confirmationSponsoring');

Route::prefix('form')->group(function () {
    Route::post('/inscription', [FormInscritController::class, 'submit'])->name('form.register.submit');
    Route::post('/sponsor', [FormSponsorController::class, 'submit'])->name('form.sponsor.submit');
    Route::post('/conferencier', [ConferenceController::class, 'submit'])->name('form.conferencier.submit');
});
Route::get('/conference-form', function () {
        return view('conference_form');
    })->name('conference.form');
Route::post('/conference-store', [ConferenceController::class, 'store'])->name('conference.store');

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/participants', [ParticipantController::class, 'index'])->name('participants.index');
    Route::get('/participants/{id}/edit', [ParticipantController::class, 'edit'])->name('participants.edit');
    Route::put('/participants/{id}', [ParticipantController::class, 'update'])->name('participants.update');
    Route::delete('/participants/{id}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

    Route::get('/participants/export', [ParticipantController::class, 'export'])->name('participants.export');


    Route::get('/sponsors', [SponsorController::class, 'index'])->name('sponsors.index');
    Route::get('/sponsors/{id}/edit', [SponsorController::class, 'edit'])->name('sponsors.edit');
    Route::put('/sponsors/{id}', [SponsorController::class, 'update'])->name('sponsors.update');
    Route::delete('/sponsors/{id}', [SponsorController::class, 'destroy'])->name('sponsors.destroy');
    Route::get('/sponsors/export', [SponsorController::class, 'export'])->name('sponsors.export');
    
    Route::get('/conferenciers', [ConferencierController::class, 'index'])->name('conferenciers.index');
    Route::get('/conferenciers/{id}/edit', [ConferencierController::class, 'edit'])->name('conferenciers.edit');
    Route::put('/conferenciers/{id}', [ConferencierController::class, 'update'])->name('conferenciers.update');
    Route::delete('/conferenciers/{id}', [ConferencierController::class, 'destroy'])->name('conferenciers.destroy');
    Route::get('/conferenciers/export', [ConferencierController::class, 'export'])->name('conferenciers.export');
    

    
});


