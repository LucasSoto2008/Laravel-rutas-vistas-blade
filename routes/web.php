<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio', [
        'alumno' => 'Lucas Soto',
        'esAdmin' => true
    ]);
})->name('inicio');

Route::get('/catalogo', function () {
    $insumos = [
        ['nombre' => 'Arduino Uno', 'precio' => 25.50],
        ['nombre' => 'Estaño', 'precio' => 5.00],
        ['nombre' => 'Protoboard', 'precio' => 8.20],
    ];
    return view('catalogo', compact('insumos'));
})->name('catalogo');

Route::get('/insumo/{id}', function ($id) {
    return view('detalle', ['id' => $id]);
})->name('detalle');
