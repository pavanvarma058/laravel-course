<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});

Route::view('/', 'welcome', [
    'greeting' => 'Hello',
    'person' => request('person', 'World'),
]);

Route::view('/about', 'about', [
    'tasks' => [
        'Finish Laravel Course',
        'Built a project',
        'Add it to Resume',
    ]
]);

Route::view('/contact', 'contact');
