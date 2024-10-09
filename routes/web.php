<?php

use App\Http\Controllers\FormInscritController;
use Illuminate\Support\Facades\Route;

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
});

Route::get('/apropos', function () {
    return view('apropos');
});

Route::get('/confirmationSponsoring', function () {
    return view('confirmationSponsoring');
});
Route::post('/form/submit', [FormInscritController::class, 'submit'])->name('form.submit');
Route::get('/form/confirmation', function () {
    return view('confirmation');
})->name('form.confirmation'); // Route to confirmation page