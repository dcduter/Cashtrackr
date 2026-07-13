{{--
  ¿Qué hace?: Muestra el formulario donde los usuarios ingresan su nombre, email y contraseña para registrarse.
  Recibe información de: El RegisterController (puede recibir mensajes de error si la validación falla para mostrarlos).
  Envía información a: La ruta POST 'register.store' con los datos ingresados para que sean procesados por RegisterController.
  Cambio por IA
--}}
{{-- Hereda la estructura HTML principal desde el archivo de diseño base ('layouts.auth') --}}
@extends("layouts.auth") {{-- se usa la --}}

{{-- Bloque que define el título de la página (que se inyecta en el <title> del layout) --}}
@section('title')
    Crear Cuenta
@endsection

{{-- Bloque que define el contenido del formulario que se inyectará en el cuerpo del layout --}}
@section('auth-contents')
  

    {{-- Inicio del formulario. El método POST envía los datos de manera oculta y segura. Se envía a la URL de 'register.store' --}}
    <form class="mt-14 space-y-5" novalidate method="POST" action="{{ route('register.store') }}">
        
        {{-- Contenedor para la etiqueta y el input del Nombre --}}
        <div class="space-y-2">
            {{-- Texto de la etiqueta para el nombre --}}
            <label class="font-bold text-2xl block" for="name">Nombre</label>

            {{-- Campo de texto donde el usuario escribirá su nombre --}}
            <input id="name" 
            type="text" 
            placeholder="Tu Nombre" 
            class="w-full border border-gray-300 p-3 rounded-lg" 
            name="name" {{-- El nombre de la variable que llegará al controlador --}}
            value="{{ old('name') }}" {{-- Mantiene el valor previo escrito si la página se recarga por un error --}}
            />
        </div>

        {{-- Directiva Blade: Se ejecuta solo si el controlador devolvió un error para el campo "name" --}}
        @error("name")
            {{-- Párrafo en texto rojo que muestra el mensaje de error específico --}}
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror

        {{-- Contenedor para la etiqueta y el input del Email --}}
        <div class="space-y-2">
            {{-- Texto de la etiqueta para el email --}}
            <label class="font-bold text-2xl block" for="email">Email</label>

            {{-- Campo de tipo email (valida formato de correo de forma nativa) --}}
            <input id="email" 
            type="email" 
            placeholder="Email de Registro" 
            class="w-full border border-gray-300 p-3 rounded-lg" 
            name="email" {{-- El nombre de la variable de correo que llegará al controlador --}}
            value="{{old('email')}}" {{-- Mantiene el correo previo escrito si hay un error --}}
            />
        </div>

        {{-- Directiva Blade: Se ejecuta solo si el controlador devolvió un error para el campo "email" --}}
        @error("email")
            {{-- Muestra el mensaje de error para el correo en texto rojo --}}
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror

        {{-- Contenedor para la etiqueta y el input de la Contraseña --}}
        <div class="space-y-2">
            {{-- Texto de la etiqueta para el password --}}
            <label class="font-bold text-2xl block">Password</label>

            {{-- Campo de tipo password para que los caracteres se oculten al escribir --}}
            <input type="password" 
            placeholder="Password de Registro" 
            class="w-full border border-gray-300 p-3 rounded-lg"
             name="password" /> {{-- La variable con la contraseña enviada al controlador --}}
        </div>

        {{-- Directiva Blade: Se ejecuta solo si hay error en la contraseña (ej. muy corta, vacía) --}}
        @error("password")
            {{-- Muestra el error de la contraseña en color rojo --}}
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror

        {{-- Contenedor para la etiqueta y el input de Confirmar Contraseña --}}
        <div class="space-y-2">
            {{-- Texto de la etiqueta para confirmar password --}}
            <label class="font-bold text-2xl block" for="password_confirmation">Repetir Password</label>

            {{-- Segundo campo de contraseña para asegurar que el usuario no cometió un error tipográfico --}}
            <input type="password" 
            placeholder="Password de Registro" 
            class="w-full border border-gray-300 p-3 rounded-lg"
            name="password_confirmation" /> {{-- Nombre estándar en Laravel que se usa para verificar que las contraseñas coinciden --}}
        </div>

        {{-- Botón (Input de tipo submit) que al hacer clic ejecutará el envío (action) del formulario hacia la ruta --}}
        <input type="submit" value='Registrarme'
            class="bg-purple-950 hover:bg-purple-800 w-full p-3 rounded-lg text-white font-bold  text-xl cursor-pointer" />
    </form>
@endsection