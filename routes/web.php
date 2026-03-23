<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Nova ruta za blog
Route::get('/blog', function () {
    return view('blog');
});

Route::get('/blog', function () {
    $naslov = 'Moj sjajni blog';
    $clanci = ['Uvod u Laravel', 'PHP osnove', 'MySQL za početnike'];

    return view('blog', [
        'naslov' => $naslov,
        'clanci' => $clanci,
    ]);
});

Route::get('/pozdrav/stjepan', function () {
    $naslov = 'Pozdrav Stjepane!';
    $clanci = ['Uvod u Laravel', 'PHP osnove', 'MySQL za početnike'];

    return view('blog', [
        'naslov' => $naslov,
        'clanci' => $clanci,
    ]);
});
Route::get('/api/automobili', function () {
    return response()->json([
        [
            'id'      => 1,
            'marka'   => 'Toyota',
            'model'   => 'Avensis',
            'godina'  => 2010,
        ],
        [
            'id'      => 2,
            'marka'   => 'Toyota',
            'model'   => 'rav 4',
            'godina'  => 2020,
        ],
        [
            'id'      => 3,
            'marka'   => 'Mazda',
            'model'   => '6',
            'godina'  => 2007,
        ],
    ]);
});
Route::get('/skola', function () {
    return view('skola', [
        'ime_skole' => 'Tehnička škola Daruvar',
        'predmeti'  => [
            'Baze podataka',
            'Web dizajn',
            'Programiranje',
            'Sigurnost informacijskih sustava',
        ],
    ]);
});
Route::get('/automobili', function () {
    return response()->json([
        [
            'id'      => 1,
            'marka'   => 'Toyota',
            'model'   => 'Avensis',
            'godina'  => 2010,
        ],
        [
            'id'      => 2,
            'marka'   => 'Toyota',
            'model'   => 'rav 4',
            'godina'  => 2020,
        ],
        [
            'id'      => 3,
            'marka'   => 'Mazda',
            'model'   => '6',
            'godina'  => 2007,
        ],
    ]);
});