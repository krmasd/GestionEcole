<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\ProfController;
use App\Http\Controllers\ClasseController;


Route::get('/', function () {
    return view('welcome');
});

Route::controller(EleveController::class)->group(function(){
Route::resource('eleve',EleveController::class);
Route::get('classe/{slug}/eleve','index')->name('eleve.classe');
Route::resource('professeur',ProfController::class);
Route::resource('classe',ClasseController::class);
Route::get('/pdf', [EleveController::class, 'creerPDF'])->name("pdf");

});

