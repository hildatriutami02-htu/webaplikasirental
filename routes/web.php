<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListItemController;

//Hilda Tri Utami
//Route::get('/', function () {
  //  return view('welcome');
//});

//Hilda Tri Utami
//Route::get('/user/{id}', function ($id) {
  //  return 'user dengan ID ' . $id;
//});

//Hilda Tri Utami
//Route::prefix('admin')->group(function () {
  //  Route::get('/dashboard', function () {
    //    return 'Admin Dashboard';
    //});

    //Route::get('/users', function () {
      //  return 'Admin Users';
    //});
//});

//Hilda Tri Utami
//Route::get('/listbarang/{id}/{nama}', function($id, $nama){
  //  return view('list_barang', compact('id', 'nama'));
//});

//Route::get('/listbarang/{id}/{nama}', [ListBarangController::class, 'tampilkan']);

Route::get('/listitem', [ListItemController::class, 'index']);