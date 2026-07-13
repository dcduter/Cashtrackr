<?php
/*
 * ¿Qué hace?: Controla el proceso de registro de nuevos usuarios, mostrando el formulario y guardando los datos válidos.
 * Recibe información de: Las rutas web (petición GET para mostrar la vista, petición POST con los datos del formulario de registro).
 * Envía información a: La base de datos (para crear el usuario), dispara una notificación de email, y redirige a la vista de verificación.
 * Cambio por IA
 */

// Define en qué carpeta virtual se encuentra este archivo para que Laravel lo ubique
namespace App\Http\Controllers\Auth;

// Importa la clase base para todos los controladores
use App\Http\Controllers\Controller;
// Importa la clase con las reglas de validación para el registro
use App\Http\Requests\SignupRequest;
// Importa el evento que se lanza cuando un usuario se registra
use Illuminate\Auth\Events\Registered;
// Importa el modelo de Usuario que interactúa con la base de datos
use App\Models\User;
// Importa la clase Request base de Laravel
use Illuminate\Http\Request;
// Importa la clase que maneja las sesiones de usuario (logueo)
use Illuminate\Support\Facades\Auth;

// Clase controlador para el registro, hereda del Controller principal
class RegisterController extends Controller
{
    // Método que se ejecuta para mostrar el formulario HTML en pantalla
    public function index(){
         // Retorna la vista (archivo blade) del formulario de registro
         return view("auth.register");
    }

    // Método que recibe y procesa los datos del formulario cuando el usuario los envía
    // Usa SignupRequest para validar los datos de forma automática antes de ejecutarse
    public function store(SignupRequest $request){

        /* con validate se puede obtener los datos que pasaron las reglas de validación exitosamente */
        $data = $request->validated();

        /* Crea un nuevo usuario en la base de datos con los datos validados y lo guarda en $user */
        $user = User::create($data);

        // Dispara el evento 'Registered' para que Laravel sepa que hay un usuario nuevo (esto suele disparar el email)
        event(new Registered($user));

        /* se usa el Auth de supportFacades que sirve para logear al usuario automáticamente sin pedirle la clave de nuevo */
        Auth::login($user);


        /* Redirecciona al usuario a la vista que le avisa que revise su email ('verification.notice') */
        return redirect()->route('verification.notice');

    //   return redirect()->route('login');
    }
}
