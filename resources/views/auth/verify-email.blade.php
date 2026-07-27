{{--
  ¿Qué hace?: Muestra un mensaje al usuario indicando que su cuenta fue creada y que debe revisar su email para verificarla.
  Recibe información de: El controlador (RegisterController) que redirige a esta vista después de un registro exitoso.
  Envía información a: El navegador del usuario para mostrar el contenido HTML.
  Cambio por IA
--}}
{{-- Hereda el diseño base (plantilla) del archivo 'layouts.auth' --}}
@extends('layouts.auth')

{{-- Define la sección 'title' que aparecerá en la pestaña del navegador o encabezado --}}
@section('title')
    Confirma tu cuenta
@endsection

{{-- Define el contenido que se inyectará en la sección 'auth-contents' del layout --}}
@section('auth-contents')
    {{-- Párrafo que indica al usuario que revise su e-mail para confirmar la cuenta --}}
    <p class="text-3xl mb-4">Tu cuenta fue creada con exito. Confirma tu cuenta, revisa tu e-mail</p>

    @if (session('success'))
        <x-alert :message="session('success')" />
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf

      <input type="submit"
             class="bg-amber-500 w-full text-center mt-5 px-5 py-2 uppercase font-bold cursor-pointer"
             value="Reenviar correo de verificación"
      >

    </form>
@endsection