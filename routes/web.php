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

Route::get('/ideas', function (){
    $ideas = session()->get('ideas', []);


    return view('ideas', [
        'ideas' => $ideas,
    ]);
});

Route::post('/ideas', function (){
    $idea = request('idea');

    session()->push('ideas', $idea);
    return redirect('/ideas');
});

Route::get('/delete-idea', function () {
    session()->forget('ideas');
    return redirect('/ideas');
});
