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

// index
Route::get('/ideas', function (){
//    $ideas = session()->get('ideas', []);
//    $ideas = DB::table('ideas')->get();

//    $ideas = Idea::where('state', 'pending')->get();
    $ideas = Idea::all();

    return view('ideas.index', [
        'ideas' => $ideas,
    ]);
});

// show
Route::get('/ideas/{idea}', function (Idea $idea){

//    $idea = Idea::findOrFail($id);

//    if(is_null($idea)){
//        abort(404);
//    }
    return view('ideas.show', [
        'idea' => $idea,
    ]);
});

// edit
Route::get('/ideas/{idea}/edit', function (Idea $idea){
    return view('ideas.edit', [
        'idea' => $idea,
    ]);
});

// Update
Route::patch('/ideas/{idea}', function (Idea $idea){
    $idea->update([
        'description' => request('description'),
    ]);

    return redirect("/ideas/{$idea->id}");
});

// store
Route::post('/ideas', function (){
    $idea = request('description');

//    session()->push('ideas', $idea);

    Idea::create([
        'description' => $idea,
        'state' => 'pending',
    ]);
    return redirect('/ideas');
});

// destroy
Route::delete('/ideas/{idea}', function (Idea $idea){
    $idea->delete();
    return redirect('/ideas');
});

//Route::get('/delete-ideas', function () {
////    session()->forget('ideas');
//    Idea::truncate(); // delete's all of the rows
//    return redirect('/ideas');
//});
