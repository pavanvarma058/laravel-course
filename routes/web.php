<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use Illuminate\Support\Facades\Route;
use \Illuminate\Support\Facades\DB;
use App\Models\Idea;
use \App\Http\Controllers\IdeaController;

Route::view('/contact', 'contact');

// index
Route::get('/', function () {return view('welcome');});
Route::get('/ideas', [IdeaController::class, 'index']);
Route::get('/ideas/create', [IdeaController::class, 'create']);
Route::post('/ideas', [IdeaController::class, 'store']);
Route::get('/ideas/{idea}', [IdeaController::class, 'show']);
Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit']);
Route::patch('/ideas/{idea}', [IdeaController::class, 'update']);
Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy']);

Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::get('/login', [SessionsController::class, 'create']);
Route::post('/login', [SessionsController::class, 'store']);
Route::delete('/logout', [SessionsController::class, 'destroy']);

// Original Routes+controllers
//Route::get('/ideas', function (){
////    $ideas = session()->get('ideas', []);
////    $ideas = DB::table('ideas')->get();
//
////    $ideas = Idea::where('state', 'pending')->get();
//
//});

// create
//Route::get('/ideas/create', function (){
//    return view('ideas.create');
//});

// show
//Route::get('/ideas/{idea}', function (Idea $idea){
//
////    $idea = Idea::findOrFail($id);
//
////    if(is_null($idea)){
////        abort(404);
////    }
//    return view('ideas.show', [
//        'idea' => $idea,
//    ]);
//});

// store
//Route::post('/ideas', function (){
//    $idea = request('description');
//
////    session()->push('ideas', $idea);
//
//    Idea::create([
//        'description' => $idea,
//        'state' => 'pending',
//    ]);
//    return redirect('/ideas');
//});

// edit
//Route::get('/ideas/{idea}/edit', function (Idea $idea){
//    return view('ideas.edit', [
//        'idea' => $idea,
//    ]);
//});

// Update
//Route::patch('/ideas/{idea}', function (Idea $idea){
//    $idea->update([
//        'description' => request('description'),
//    ]);
//
//    return redirect("/ideas/{$idea->id}");
//});

// destroy
//Route::delete('/ideas/{idea}', function (Idea $idea){
//    $idea->delete();
//    return redirect('/ideas');
//});



//Route::get('/delete-ideas', function () {
////    session()->forget('ideas');
//    Idea::truncate(); // delete's all of the rows
//    return redirect('/ideas');
//});


//Route::get('/', function () {
//    return view('welcome');
//});

//Route::view('/', 'welcome', [
//    'greeting' => 'Hello',
//    'person' => request('person', 'World'),
//]);

Route::view('/about', 'about', [
//    'tasks' => [
//        'Finish Laravel Course',
//        'Built a project',
//        'Add it to Resume',
//    ]
]);
