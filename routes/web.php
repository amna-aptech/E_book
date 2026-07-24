<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\WebController;
use App\Models\book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $book = book::all();
    return view('user.index' , compact('book'));
});

Route::get('/about' , [WebController::class , 'about']);
Route::get('/add_author' , [AdminController::class , 'add_author']);
Route::post('/add_author_data' , [AdminController::class , 'add_author_data']);
Route::get('/all_author' , [AdminController::class , 'all_author']);
Route::get('/delete_author/{id}' , [AdminController::class,'delete_author']);
Route::get('/edit_author/{id}' , [AdminController::class, 'edit_author']);
Route::post('/edit_author_data/{id}' , [AdminController::class , 'edit_author_data']);
Route::get('/add_book' , [AuthorController::class , 'add_book']);
Route::get('/all_book' , [AuthorController::class , 'all_book']);
Route::post('/add_book_data' , [AuthorController::class , 'add_book_data']);
Route::post('/add_book_data' , [AuthorController::class , 'add_book_data']);
Route::get('/order/{id}' , [WebController::class , 'order']);
Route::post('/add_order/{id}' , [WebController::class , 'add_order']);


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {

       

                  if(Auth::id()){
               if(Auth::User()->user_role == "0"){
                     $book = book::all();
                    return view('user.index' , compact('book'));
               }
               else if(Auth::User()->user_role == "1"){
                  return view('author.index');
               }else{
                 return view('admin.index');
               }
        }
        else{
            return redirect()->back();
        }







    })->name('dashboard');
});
