<?php
/*
 * ¿Qué hace?: Define las rutas web principales de la aplicación, como el registro, login y verificación de correo.
 * Recibe información de: Las peticiones HTTP (GET y POST) desde el navegador del usuario.
 * Envía información a: Los controladores (RegisterController, LoginController) para procesar las peticiones, o devuelve vistas (HTML) al navegador.
 * Cambio por IA
 */

// Importa la clase para manejar la petición de verificación de email
use Illuminate\Foundation\Auth\EmailVerificationRequest;
// Importa la clase Route (Fachada) que permite definir las rutas web
use Illuminate\Support\Facades\Route;
// Importa el controlador encargado de registrar usuarios
use App\Http\Controllers\Auth\RegisterController;
// Importa el controlador encargado de iniciar sesión (login)
use App\Http\Controllers\login\LoginController;

// Define la ruta principal o raíz ('/'). Cuando el usuario entra por GET
Route::get('/', function () {
    // Devuelve la vista (archivo HTML/Blade) llamada 'welcome' al navegador
    return view('welcome');
});

// Define la ruta GET '/auth/register' que muestra el formulario de registro. Usa el método 'index' de RegisterController
Route::get('/auth/register', [RegisterController::class, 'index'] )->name('register');

// Define la ruta POST '/auth/register' para recibir los datos del formulario. Usa el método 'store' de RegisterController
Route::post('/auth/register', [RegisterController::class, 'store'] )->name('register.store');

// Define la ruta GET '/auth/login' que muestra el formulario de login. Usa el método 'index' de LoginController
Route::get('/auth/login', [LoginController::class, 'index'])->name('login');

// Define la ruta POST '/auth/login' para recibir los datos del formulario. Usa el método 'store' de LoginController
Route::post('/auth/login', [LoginController::class, 'store'])->name('login.store');

// Define la ruta GET para verificar el email usando 'id' y 'hash' en la URL
Route::get('/emai/verify/{id}/{hash}', function(EmailVerificationRequest $request){

    /* Marca el email del usuario como verificado en la base de datos */
    $request->fulfill();

    // Redirige al usuario a la página de dashboard (corregido por IA)
    return redirect()->route('dashboard')->with('success', 'Email verificado exitosamente');

// Requiere que el usuario esté autenticado ('auth') y que la URL tenga firma válida ('signed')
})->middleware(['auth', 'signed'])->name('verification.verify');


// Define la ruta GET que avisa al usuario de que debe verificar su correo
Route::get('/emai/verify/', function() {
    // Retorna la vista con el mensaje de "revisa tu email"
    return view('auth.verify-email');
// Solo los usuarios autenticados pueden ver esta ruta
})->middleware('auth')->name('verification.notice');

/* debe estar autenticado para que se envie el correo de verificacion */
Route::post('/email/verification-notification', function(Request $request){
    
    $request->user()->sendEmailVerificationNotification(); /* se envia el email de verificacion*/

    /* se devuelve y da un mensaje de exito */
    return back()->with('success', 'Se ha enviado un nuevo correo de verificación');
    
})->middleware(['auth', 'throttle:1,1'])->name('vefication.send');

Route::get('/dashboard', function() {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//metodo controlador
