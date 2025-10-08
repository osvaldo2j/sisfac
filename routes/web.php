<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::view('/login', 'auth.login')->name('login');
Route::view('/', 'dashboard')->name('dashboard');
Route::view('/documentos', 'documentos')->name('web.documentos');
Route::view('/clientes', 'clientes')->name('web.clientes');
Route::view('/produtos', 'produtos')->name('web.produtos');
Route::view('/pos', 'pos')->name('web.pos');
Route::view('/relatorios', 'relatorios')->name('web.relatorios');
Route::view('/definicoes', 'settings')->name('web.settings');
Route::view('/api-docs', 'api-docs')->name('api-docs');

Route::fallback(function () {
    return redirect()->route('dashboard');
});
