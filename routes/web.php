<?php

use App\Http\Controllers\AdminSolicitudController;
use App\Http\Controllers\SolicitudPublicaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::view('/', 'publico.inicio')->name('inicio');

Route::get('/solicitar', [SolicitudPublicaController::class, 'create'])->name('solicitudes.create');

Route::post('/solicitudes', [SolicitudPublicaController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('solicitudes.store');

Route::get('/consultar', [SolicitudPublicaController::class, 'consultar'])
    ->middleware('throttle:15,1')
    ->name('solicitudes.consultar');

// Autenticación administrativa
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('admin.dashboard');
    }
    return view('admin.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $credenciales = $request->only('email', 'password');

    if (Auth::attempt($credenciales, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }

    return back()
        ->withInput($request->only('email'))
        ->withErrors(['email' => 'Las credenciales no son válidas.']);
})->middleware('throttle:10,1')->name('login.post');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->middleware('auth')->name('logout');

// Panel administrativo (protegido por sesión)
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminSolicitudController::class, 'dashboard'])->name('dashboard');
    Route::get('/solicitudes', [AdminSolicitudController::class, 'index'])->name('solicitudes.index');
    Route::get('/solicitudes/{solicitud}', [AdminSolicitudController::class, 'show'])->name('solicitudes.show');
    Route::patch('/solicitudes/{solicitud}', [AdminSolicitudController::class, 'update'])->name('solicitudes.update');
});