<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BundleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GymController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RoleController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UsersController;
use App\Models\Gym;

      //public routes
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);


Route::middleware('auth:sanctum')->group(function () {

   //protected routes
 Route::post('/saveRole',[RoleController::class,'createRole']);
 Route::get('/getRoles',[RoleController::class,'readAllRoles']);
 Route::get('/getRole/{id}',[RoleController::class,'readRole']);
 Route::post('/updateRole/{id}',[RoleController::class,'updateRole']);
 Route::delete('/deleteRole/{id}',[RoleController::class,'deleteRole']);

 Route::post('/saveCategory',[CategoryController::class,'createCategory']);
 Route::get('/getCategories',[CategoryController::class,'readAllCategories']);
 Route::get('/getCategory/{id}',[CategoryController::class,'readCategory']);  
 Route::post('/updateCategory/{id}',[CategoryController::class,'updateCategory']);
 Route::delete('/deleteCategory/{id}',[CategoryController::class,'deleteCategory']);

 Route::post('/saveGym',[GymController::class,'createGym']);
 Route::get('/getGyms',[GymController::class,'readAllGyms']);
 Route::get('/getGym/{id}',[GymController::class,'readGym']);
 Route::post('/updateGym/{id}',[GymController::class,'updateGym']);
 Route::delete('/deleteGym/{id}',[GymController::class,'deleteGym']); 

 Route::post('/saveBundle',[BundleController::class,'createBundle']);
 Route::get('/getBundles',[BundleController::class,'readAllBundles']);
 Route::get('/getBundle/{id}',[BundleController::class,'readBundle']);
 Route::post('/updateBundle/{id}',[BundleController::class,'updateBundle']);
 Route::delete('/deleteBundle/{id}',[BundleController::class,'deleteBundle']);
   
 Route::post('/saveSubscription',[SubscriptionController::class,'createSubscription']);
 Route::get('/getSubscriptions',[SubscriptionController::class,'readAllSubscriptions']);
 Route::get('/getSubscription/{id}',[SubscriptionController::class,'readSubscription']);
 Route::post('/updateSubscription/{id}',[SubscriptionController::class,'updateSubscription']);
 Route::delete('/deleteSubscription/{id}',[SubscriptionController::class,'deleteSubscription']);

  Route::post('/saveUsers',[UsersController::class,'createUsers']);
  Route::get('/getUsers',[UsersController::class,'readAllUsers']);
  Route::get('/getUser/{id}',[UsersController::class,'readUser']);
  Route::post('/updateUser/{id}',[UsersController::class,'updateUsers']);
  Route::delete('/deleteUser/{id}',[UsersController::class,'deleteUsers']);

});