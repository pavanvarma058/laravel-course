<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\IdeaController;
use App\Models\Idea;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::view('/contact', 'contact');
Route::view('/about', 'about');

// Ideas
Route::middleware('auth')->group(function () {
    Route::get('/ideas', [IdeaController::class, 'index'])->name('ideas.index');
    Route::get('/ideas/create', [IdeaController::class, 'create'])->name('ideas.create');
    Route::post('/ideas', [IdeaController::class, 'store'])->name('ideas.store');
    Route::get('/ideas/{idea}', [IdeaController::class, 'show'])->name('ideas.show');
    Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit'])->name('ideas.edit');
    Route::patch('/ideas/{idea}', [IdeaController::class, 'update'])->name('ideas.update');
    Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy'])->name('ideas.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create']);
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/login', [SessionsController::class, 'store']);
});

Route::delete('/logout', [SessionsController::class, 'destroy'])->middleware('auth')->name('logout');

 // Admin
Route::get('/admin', function () {
    Gate::authorize('view-admin');

    return 'Private admin only area';
});

// Original Routes+controllers
// Route::get('/ideas', function (){
// //    $ideas = session()->get('ideas', []);
// //    $ideas = DB::table('ideas')->get();
//
// //    $ideas = Idea::where('state', 'pending')->get();
//
// });

// create
// Route::get('/ideas/create', function (){
//    return view('ideas.create');
// });

// show
// Route::get('/ideas/{idea}', function (Idea $idea){
//
// //    $idea = Idea::findOrFail($id);
//
// //    if(is_null($idea)){
// //        abort(404);
// //    }
//    return view('ideas.show', [
//        'idea' => $idea,
//    ]);
// });

// store
// Route::post('/ideas', function (){
//    $idea = request('description');
//
// //    session()->push('ideas', $idea);
//
//    Idea::create([
//        'description' => $idea,
//        'state' => 'pending',
//    ]);
//    return redirect('/ideas');
// });

// edit
// Route::get('/ideas/{idea}/edit', function (Idea $idea){
//    return view('ideas.edit', [
//        'idea' => $idea,
//    ]);
// });

// Update
// Route::patch('/ideas/{idea}', function (Idea $idea){
//    $idea->update([
//        'description' => request('description'),
//    ]);
//
//    return redirect("/ideas/{$idea->id}");
// });

// destroy
// Route::delete('/ideas/{idea}', function (Idea $idea){
//    $idea->delete();
//    return redirect('/ideas');
// });

// Route::get('/delete-ideas', function () {
// //    session()->forget('ideas');
//    Idea::truncate(); // delete's all of the rows
//    return redirect('/ideas');
// });

// Route::get('/', function () {
//    return view('welcome');
// });

// Route::view('/', 'welcome', [
//    'greeting' => 'Hello',
//    'person' => request('person', 'World'),
// ]);

// Route::view('/about', 'about', [
//    'tasks' => [
//        'Finish Laravel Course',
//        'Built a project',
//        'Add it to Resume',
//    ]
// ]);
