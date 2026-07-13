# Arquitectura del Flujo de Registro (Cashtrackr)

> [!NOTE]
> Esta documentación detalla el flujo de registro que hemos revisado, basándonos en los estándares MVC de Laravel y tus reglas de seguridad.

## Descripción General
El sistema implementa el patrón de arquitectura **MVC (Modelo-Vista-Controlador)** nativo de Laravel para manejar el alta de nuevos usuarios. El flujo está diseñado para garantizar la validación estricta de datos, la seguridad en la base de datos y la escalabilidad mediante eventos.

## Componentes Involucrados

1. **Vista (`resources/views/auth/register.blade.php`)**
   - Interfaz de usuario donde se capturan los datos. Renderizada por el método `index()` del controlador.

2. **Controlador (`app/Http/Controllers/Auth/RegisterController.php`)**
   - Orquesta la lógica de negocio. Recibe la petición HTTP, solicita la validación a la capa de Request, interactúa con el modelo y dispara los eventos pertinentes.

3. **Form Request (`app/Http/Requests/SignupRequest.php`)**
   - **Capa de Seguridad:** Se encarga de validar y sanitizar los datos de entrada antes de que el controlador los procese. Es una mitigación directa contra inyecciones y datos maliciosos (alineado con directrices OWASP).

4. **Modelo (`app/Models/User.php`)**
   - Interactúa con la base de datos usando **Eloquent ORM**. La creación del registro (`User::create()`) utiliza sentencias preparadas de PDO por debajo, lo que previene ataques de **Inyección SQL**.

5. **Evento (`Illuminate\Auth\Events\Registered`)**
   - Mecanismo de desacoplamiento. Permite que otras partes del sistema (listeners) reaccionen al registro de un nuevo usuario en segundo plano (por ejemplo, para enviar correos de verificación o registrar logs) sin bloquear el controlador principal.

---

## Diagrama de Flujo (Secuencia)

A continuación se muestra cómo viaja la información desde que el usuario da clic en "Registrarse" hasta que se guarda en la base de datos:

```mermaid
sequenceDiagram
    actor Usuario
    participant V as Vista (register.blade.php)
    participant C as RegisterController
    participant R as SignupRequest (Validación)
    participant M as Modelo User (Eloquent)
    participant E as Evento (Registered)
    participant DB as Base de Datos

    Usuario->>V: Llena formulario y envía POST
    V->>C: Ejecuta el método store()
    C->>R: Inyecta y valida la petición HTTP ($request->validated())
    R-->>C: Devuelve el array de datos limpios y seguros
    C->>M: Llama a User::create($data)
    M->>DB: Ejecuta Inserción SQL (Prepared Statement)
    DB-->>M: Fila creada con éxito
    M-->>C: Devuelve instancia del Usuario
    C->>E: Dispara event(new Registered($user))
    E-->>C: Activa listeners (ej. enviar email)
    C->>Usuario: Redirige a ruta 'login' (Flujo completado)
```
