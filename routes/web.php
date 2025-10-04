<?php

use App\Http\Controllers\Admin\SecondController;
use App\Http\Controllers\Front\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test1{id}', function ($id) {
    return 'welcome';
})->name('test1');


//namespace in laravel 8
//Route::get('users', [UserController::class,'showUserName']);

Route::group(['prefix' => 'users'], function () {
   Route::get('/', [UserController::class,'showUserName']);
});


Route::get('index', [UserController::class,'getIndex']);



//2 ways for get
Route::get('second',[SecondController::class,'showUserSecond']);

Route::group(['namespace' => 'Admin'], function () {
    Route::get('second',[SecondController::class,'showUserSecond']);
});

//2 way for middleware
Route::group(['middleware'=>'auth'],function (){
    Route::get('secondd',[UserController::class,'showUserSecond']);
});


Route::get('second',[SecondController::class,'showUserSecond'])->middleware('auth');

Route::get('login',function (){
    return "hi";
})->name('login');;


//Resource
Route::resource('news',NewsController::class);

//view
Route::get('/',function (){
   return view('welcome');
});

Route::get('/', [UserController::class, 'getIndex']);


Auth::routes(['verify' => true]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->middleware(['auth', 'verified']);


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
