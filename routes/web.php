<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\StreakController;

use App\Services\StreakService;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');


Route::get('/', function () {
    return auth()->check() ? redirect()->route('menuPage') : redirect()->route('welcome');
});


Route::middleware(['guest'])->group(function () {
 
    Route::get('/register', [RegisterController::class, 'registerPage'])->name('registerPage');
    Route::post('register', [RegisterController::class, 'register'])->name('register');


    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});


Route::middleware(['auth'])->group(function () {

    Route::get('/menu', [MenuController::class, 'menuPage'])->name('menuPage');
    Route::get('/dashboard', [RegisterController::class, 'dashboard'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'homePage'])->name('homePage');

 
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

 
    Route::get('/todos', [TodoController::class, 'index'])->name('todos');
    Route::get('/todos/create', [TodoController::class, 'create'])->name('todos.create');
    Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
    Route::patch('/todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
    Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');
    Route::resource('todos', TodoController::class);
    

   
    Route::resource('notes', NoteController::class);
});



Route::middleware(['auth'])->group(function () {
    Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
    Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');
    Route::get('/groups/{group}/edit', [GroupController::class, 'edit'])->name('groups.edit');
    Route::put('/groups/{group}', [GroupController::class, 'update'])->name('groups.update');
    Route::delete('/groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');
    Route::get('/groups/join/{inviteCode}', [GroupController::class, 'join'])->name('groups.join');
    Route::get('/groups/{group}/leaderboard', [GroupController::class, 'leaderboard'])->name('groups.leaderboard');
    Route::post('/groups/{group}/regenerate-invite', [GroupController::class, 'regenerateInviteCode'])->name('groups.regenerateInvite');
});


Route::get('/groups/{group}/leaderboard', [LeaderboardController::class, 'show'])->name('leaderboard.show');


Route::get('/streaks/stats', [StreakController::class, 'userStats'])->name('streaks.stats');


Route::middleware('auth')->group(function () {
    Route::get('/streaks/stats', [StreakController::class, 'userStats'])->name('streaks.stats');
    Route::get('/groups/{group}/leaderboard', [LeaderboardController::class, 'show'])->name('leaderboard.show');
});