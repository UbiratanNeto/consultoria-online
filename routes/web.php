<?php

use Illuminate\Support\Facades\Route;

// Página inicial (landing page)
Route::view('/', 'home')->name('home');

// Anamnese: não tem link no site. O link é enviado ao aluno depois do pagamento.
Route::view('/anamnese', 'anamnese')->name('anamnese');
