<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\c1;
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

Route::get('/dashboard',[c1::class,"dashboardPage"]);

Route::get('/item1', function () { return view('item1'); })->name('item1');
Route::get('/item2', function () { return view('item2'); })->name('item2');

Route::get("/wiwi", function(){
    return "<h1>wiwiiii</h1>";
});

// CRUD ROUTES
Route::get("/addForm",[c1::class,"addForm"]);
Route::post("/addStudent",[c1::class,"addStudent"]);   
Route::get("/getStudents",[c1::class,"getStudents"]);
Route::get("/getEmployes",[c1::class,"getEmployes"]);
Route::post('/archive', [c1::class, 'archive'])->name('archive.update');
