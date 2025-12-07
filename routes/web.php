<?php

use Illuminate\Support\Facades\Route;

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


Auth::routes(['register' => false]);

Route::group(['middleware' =>['auth']], function(){
    Route::get('/home', 'HomeController@index')->name('home');

    ////////////////root//////////////

    Route::group(['middleware' => ['root']], function(){
        Route::prefix('root')->group(function(){

            

  Route::prefix('user')->group(function() {
     Route::resources([
         'all'=>'Root\UserController',
        ]);
     
    });


    Route::prefix('rol')->group(function() {
        Route::resources([
            'all'=>'Root\RolController',
           ]);
        
       });

       Route::prefix('extensions')->group(function() {
        Route::resources([
            'all'=>'Root\ExtensionController',
           ]);
        
       });


       Route::prefix('engineering')->group(function() {
        Route::resources([
            'all'=>'Root\EngineeringController',
           ]);
        
       });
           




       Route::prefix('student')->group(function() {
        Route::resources([
            'all'=>'Root\StudentController',
           ]);
        
       });
       


       Route::prefix('course')->group(function() {
        Route::resources([
            'all'=>'Root\CourseController',
           ]);
        
       });
           


Route::get ('subir archivo', 'ControladorSubirArchivo@vista');
Route::POST ('subir archivo', 'ControladorSubirArchivo@subir')->name('subir archivo');





   
        });
    });
});








