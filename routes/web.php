<?php
use App\Http\Controllers\EmpleadosController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('auth.login');
});



//Route::get('/empleados', [EmpleadosController::class, 'index']);

//Route::get('/empleados/create',[EmpleadosController::class, 'create']);


Route::resource('empleados', EmpleadosController::class)->middleware('auth');




Auth::routes();

Route::get('/empleados', [App\Http\Controllers\EmpleadosController::class, 'index'])->name('home');
