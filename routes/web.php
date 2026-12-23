<?php

use Illuminate\Support\Facades\Route;
use \Illuminate\Support\Facades\DB;
use App\Models\Idea;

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
//    $ideas = session()->get('ideas', []);
//    $ideas = DB::table('ideas')->get();

    $ideas = Idea::where('state', 'pending')->get();

    return view('ideas', [
        'ideas' => $ideas,
    ]);
});

Route::post('/ideas', function (){
    $idea = request('idea');

//    session()->push('ideas', $idea);

    Idea::create([
        'description' => $idea,
        'state' => 'pending',
    ]);
    return redirect('/ideas');
});

Route::get('/delete-idea', function () {
    session()->forget('ideas');
    return redirect('/ideas');
});
