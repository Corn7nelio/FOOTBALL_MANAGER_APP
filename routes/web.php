
<?php

use App\Http\Controllers\ButController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\JoueurController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/accueilLogin', function () {
    return view('accueilLogin');
})->name('accueilLogin');


use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// Route de login (affichage du formulaire)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Route de login (traitement du formulaire)
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended(route('accueilLogin'));
    }
    return back()->with('error', 'Email ou mot de passe incorrect');
})->name('login.post');

// Mot de passe oublié
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

Route::get('/forgot-password', function () {
    return view('auth.forgot');
})->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
    $status = Password::sendResetLink(
        $request->only('email')
    );
    return back()->with('status', __($status));
})->name('password.email');

// Routes publiques
Route::get('/equipes/index', [EquipeController::class, 'index'])->name('equipes.index');
Route::get('/equipes/show/{id}', [EquipeController::class, 'show'])->name('equipes.show');

// Routes protégées par auth
Route::middleware(['auth'])->group(function () {
    Route::get('/equipes/create', [EquipeController::class, 'create'])->name('equipes.create');
    Route::post('/equipes/store', [EquipeController::class, 'store'])->name('equipes.store');
    Route::get('/equipes/edit/{id}', [EquipeController::class, 'edit'])->name('equipes.edit');
    Route::put('/equipes/update/{id}', [EquipeController::class, 'update'])->name('equipes.update');
    Route::delete('/equipes/destroy/{id}', [EquipeController::class, 'destroy'])->name('equipes.destroy');
});

// Routes publiques
Route::get('/joueurs/index', [JoueurController::class, 'index'])->name('joueurs.index');
Route::get('/joueurs/show/{id}', [JoueurController::class, 'show'])->name('joueurs.show');

// Routes protégées par auth
Route::middleware(['auth'])->group(function () {
    Route::get('/joueurs/create', [JoueurController::class, 'create'])->name('joueurs.create');
    Route::post('/joueurs/store', [JoueurController::class, 'store'])->name('joueurs.store');
    Route::get('/joueurs/edit/{id}', [JoueurController::class, 'edit'])->name('joueurs.edit');
    Route::put('/joueurs/update/{id}', [JoueurController::class, 'update'])->name('joueurs.update');
    Route::delete('/joueurs/destroy/{id}', [JoueurController::class, 'destroy'])->name('joueurs.destroy');
});

// Routes publiques
Route::get('/matchs/index', [MatchController::class, 'index'])->name('matchs.index');
Route::get('/matchs/show/{id}', [MatchController::class, 'show'])->name('matchs.show');

// Routes protégées par auth
Route::middleware(['auth'])->group(function () {
    Route::get('/matchs/create', [MatchController::class, 'create'])->name('matchs.create');
    Route::post('/matchs/store', [MatchController::class, 'store'])->name('matchs.store');
    Route::get('/matchs/edit/{id}', [MatchController::class, 'edit'])->name('matchs.edit');
    Route::put('/matchs/update/{id}', [MatchController::class, 'update'])->name('matchs.update');
    Route::delete('/matchs/destroy/{id}', [MatchController::class, 'destroy'])->name('matchs.destroy');
});

// Routes publiques
Route::get('/buts/index', [ButController::class, 'index'])->name('buts.index');
Route::get('/buts/show/{id}', [ButController::class, 'show'])->name('buts.show');

// Routes protégées par auth
Route::middleware(['auth'])->group(function () {
    Route::get('/buts/create', [ButController::class, 'create'])->name('buts.create');
    Route::post('/buts/store', [ButController::class, 'store'])->name('buts.store');
    Route::get('/buts/edit', [ButController::class, 'edit'])->name('buts.edit');
    Route::put('/buts/update', [ButController::class, 'update'])->name('buts.update');
    Route::delete('/buts/destroy', [ButController::class, 'destroy'])->name('buts.destroy');
});
