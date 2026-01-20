<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\ProjectController;


// Project Routes start

Route::post('/projects', [ProjectController::class, 'storeProject']);
Route::get('/projects', [ProjectController::class, 'getProjects']);

Route::post('/projects/{projectId}/tasks', [ProjectController::class, 'addTask']);
Route::get('/projects/{projectId}/tasks', [ProjectController::class, 'getTasks']);

Route::patch('/tasks/{taskId}/status', [ProjectController::class, 'toggleTaskStatus']);

// Project Routes end


Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:5,1');

Route::post('/login', [LoginController::class, 'login']);


Route::middleware('auth:api')->get('/me', fn (Request $r) => $r->user());
Route::middleware(['auth:api', 'throttle:api'])->group(function () {
    // protected api routes
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->middleware('throttle:checkout');
 });
 

Route::middleware(['auth:api'])->group(function () {

    // Route::post('/products', [ProductController::class, 'store'])
    //     ->middleware('can:create,App\Models\Product');
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store'])
        ->middleware('can:create,App\Models\Product');

    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);
});
