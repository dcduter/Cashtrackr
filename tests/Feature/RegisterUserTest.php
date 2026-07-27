<?php

// Cambio por IA: Se agregaron comentarios explicativos en cada línea y bloque para fines educativos.

// Importa el trait RefreshDatabase de Laravel para resetear la base de datos después de cada prueba.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Importa el modelo User para poder interactuar con la tabla de usuarios en la base de datos.
use App\Models\User;
// Importa el evento Registered que se dispara cuando un usuario se registra.
use Illuminate\Auth\Events\Registered;
// Importa la fachada Event para manipular y simular eventos (testing).
use Illuminate\Support\Facades\Event;
// Importa la notificación VerifyEmail que se envía para verificar el correo.
use App\Notifications\VerifyEmail;
// Importa la fachada Notification para manipular y simular notificaciones (testing).
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

// uses() es una función específica de Pest PHP. Aquí le decimos que aplique RefreshDatabase a este archivo de pruebas,
// garantizando que la base de datos se limpie antes de cada test para no dejar "basura".
uses(RefreshDatabase::class);

/* abrir página de registro */
// 'it' es una función de Pest que define un caso de prueba. El primer argumento es la descripción, el segundo es un closure con la lógica.
it('shows the registration screen', function(){
    // $this->get() simula una petición HTTP GET a la ruta 'register'.
    $response = $this->get(route('register'));
    
    // assertStatus(200) verifica que la respuesta del servidor sea un código HTTP 200 (OK), es decir, que la página cargó exitosamente.
    $response->assertStatus(200);
});

// Prueba: registra a un nuevo usuario como no verificado y dispara el evento de registro.
it('registers a new user as unverified and dispatches the registered event', function (){
    // Event::fake() intercepta los eventos para que no se ejecuten realmente (evita enviar correos reales, etc.) y permite verificar si fueron llamados. Método especial para testing.
    Event::fake();

    // $this->post() simula el envío de un formulario por HTTP POST a la ruta de guardar registro, enviando un array de datos.
    $response = $this->post(route('register.store'), [
        'name' => "Juan Pila", // Nombre del usuario
        'email' => 'pila@pila.com', // Correo electrónico
        'password' => 'passWord!1...', // Contraseña
        'password_confirmation' => 'passWord!1...' // Confirmación de la contraseña
    ]);

    // assertRedirect() verifica que, tras el registro exitoso, el sistema redirija a la pantalla de aviso de verificación ('verification.notice').
    $response->assertRedirect(route('verification.notice'));
    
    // Busca en la base de datos el usuario recién creado usando su email.
    $user = User::where('email', 'pila@pila.com')->first();
    
    // expect() es una función de Pest para hacer afirmaciones (assertions). Verifica que $user NO sea nulo (es decir, sí se guardó).
    expect($user)->not->toBeNull();
    // Verifica que el nombre guardado en base de datos coincida con el enviado.
    expect($user->name)->toBe('Juan Pila');
    // Verifica que el email guardado coincida con el enviado.
    expect($user->email)->toBe('pila@pila.com');
    // hasVerifiedEmail() es un método de Laravel que verifica si el usuario ya validó su correo. expect(...)->toBeFalse() confirma que NO está verificado.
    expect($user->hasVerifiedEmail())->toBeFalse();
    // expect($user->password)->not->toBe('passWord!1...'); // (Comentado) Comprobaría que la contraseña se encriptó y no es igual a la enviada en texto plano.

    // assertDispatchedOnce() comprueba que el evento Registered fue despachado (emitido) exactamente una vez durante esta prueba.
    Event::assertDispatchedOnce(Registered::class);
});

// Prueba: debe validar los campos requeridos cuando el cuerpo de la petición está vacío.
it('should validate required fields when the request body is empty', function(){
    // Envía una petición POST a la ruta de registro, pero con un array vacío (sin datos).
    $response = $this->post(route('register.store'),[]);

    // assertSessionHasErrors() verifica que la sesión contenga errores de validación para estas claves específicas (name, email, password).
    $response->assertSessionHasErrors([
        'name',
        'email',
        'password'
    ]);

    // Aquí verifica adicionalmente que los mensajes de error devueltos coincidan exactamente con estos textos personalizados.
    $response->assertSessionHasErrors([
        'name' => 'El nombre es requerido',
        'email' => 'El email es requerido',
        'password' => 'El password es requerido'
    ]);
});

// Prueba: previene registrar direcciones de correo duplicadas.
it('prevents duplicate email addresses', function(){
    // Usa un Factory para crear rápidamente un usuario de prueba directamente en la base de datos con el email 'pila@pila.com'.
    User::factory()->create([
        'email' => 'pila@pila.com'
    ]);

    // Intenta registrar un nuevo usuario con el MISMO correo del usuario creado arriba.
    $response = $this->post(route('register.store'), [
        'name' => 'Juan Pila',
        'email' => 'pila@pila.com',
        'password' => 'passWord!1...',
        'password_confirmation' => 'passWord!1...'
    ]);

    // assertRedirect() verifica que se devuelva una redirección (usualmente de vuelta al formulario por fallar la validación).
    $response->assertRedirect();

    // Verifica que la sesión contenga el mensaje de error de validación especificando que el email ya existe.
    $response->assertSessionHasErrors([
        'email' => 'El email ya existe'
    ]);
});

// Prueba: envía la notificación por email de verificación después de registrarse.
it("sends the verification email notification after registration", function(){
    // Notification::fake() intercepta las notificaciones (como correos) para no enviarlos de verdad, permitiendo testear si se intentaron enviar. Método especial de testing.
    Notification::fake();

    // Simula una petición POST con los datos de un usuario para registrarlo.
    $response = $this->post(route('register.store'), [
        'name' => "Juan Pila",
        'email' => 'pila@pila.com',
        'password' => 'passWord!1...',
        'password_confirmation' => 'passWord!1...'
    ]);

    // Busca al usuario recién registrado en la base de datos usando su email.
    $user = User::where('email', 'pila@pila.com')->first();

    // assertSentTo() verifica que a ese $user en particular se le haya enviado la notificación VerifyEmail.
    Notification::assertSentTo($user, VerifyEmail::class);
});

// Prueba: verifica el correo del usuario mediante un enlace de verificación firmado.
it('verifies the user email from a signed verification link', function(){
    // usuario crea la cuenta - Usa factory()->unverified() para generar un usuario que NO tiene su email verificado.
    $user = User::factory()->unverified()->create();

    // Genera una URL firmada temporalmente para la ruta 'verification.verify'. 
    // Estas URLs contienen parámetros de seguridad que expiran (aquí en 60 minutos) y validan el id y un hash de seguridad del email.
    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        [
            'id' => $user->getKey(), // Obtiene la llave primaria del usuario (ID)
            'hash' => sha1($user->email) // Genera el hash de seguridad requerido para validar el email
        ]
    );

    // actúa como el usuario y accede a la url de verificación. 
    // actingAs($user) es un método MUY importante en testing de Laravel. Simula que este usuario específico ha iniciado sesión (está autenticado) para la siguiente petición.
    $response = $this->actingAs($user)->get($verificationUrl);

    // se manda al dashboard. assertRedirect comprueba que después de verificar, el sistema redirige al panel de control.
    $response->assertRedirect(route('dashboard'));

    // se espera que el usuario ya este verificado. hasVerifiedEmail() ahora debería devolver 'true' ya que entró al enlace válido.
    expect($user->hasVerifiedEmail())->toBeTrue();
});

// Prueba: no permite a un usuario NO verificado acceder al dashboard (panel de control).
it('does not allow an unverified user to access the dashboard', function(){
    // se crea un usuario no verificado en la base de datos usando factories.
    $user = User::factory()->unverified()->create();

    // se actúa como el usuario no verificado usando actingAs() simulando que está logueado, y luego hace un GET al dashboard.
    $response = $this->actingAs($user)->get(route('dashboard'));

    // se espera que se redirija a la página de verificación. El middleware de Laravel protege la ruta y, al no estar verificado, lo manda al 'verification.notice'.
    $response->assertRedirect(route('verification.notice'));
});

// Prueba: permite a un usuario verificado acceder al dashboard.
it('allows a verified user to access the dashboard', function(){
    // se crea el usuario y se marca como verificado forzando el campo 'email_verified_at' a la fecha/hora actual (now()).
    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);

    // se actúa como el usuario verificado (simulando autenticación) y se hace GET al dashboard.
    // (Nota de IA: el error reportado en la consola antes era por un error tipográfico "actiongAs" en lugar de "actingAs").
    $response = $this->actingAs($user)->get(route('dashboard'));

    // se espera que se muestre el dashboard. assertOk() es equivalente a assertStatus(200), significa que cargó correctamente sin redirecciones ni errores.
    $response->assertOk();
});
