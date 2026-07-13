<?php
/*
 * ¿Qué hace?: Construye y configura el correo electrónico con el enlace de verificación para las cuentas nuevas.
 * Recibe información de: El sistema de eventos de Laravel cuando un usuario es registrado (desde RegisterController).
 * Envía información a: El proveedor de correo configurado para hacer llegar el email a la bandeja de entrada del usuario.
 * Cambio por IA
 */

// Define dónde se encuentra esta clase dentro del proyecto
namespace App\Notifications;

// Importa trait que permite poner esta notificación en una cola (para que se envíe en segundo plano)
use Illuminate\Bus\Queueable;
// Importa interfaz para indicarle a Laravel que debe procesar este envío en segundo plano
use Illuminate\Contracts\Queue\ShouldQueue;
// Importa clase para crear la estructura de un correo electrónico
use Illuminate\Notifications\Messages\MailMessage;
// Importa la clase padre de las notificaciones
use Illuminate\Notifications\Notification;
// Importa herramienta para generar URLs dinámicas
use Illuminate\Support\Facades\URL;

// Clase de la notificación que extiende a la clase base Notification
class VerifyEmail extends Notification
{
    // Habilita a la clase para ser enviada mediante colas
    use Queueable;



    /**
     * Define por qué medios se va a enviar la notificación.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Indica que esta notificación se envía exclusivamente por correo ('mail')
        return ['mail'];
    }

    /**
     * Construye el contenido del correo electrónico que recibirá el usuario.
     */
    public function toMail(object $notifiable): MailMessage
    {
            /* Genera una URL temporal firmada con el id del usuario y un hash del email */
            // Esto crea un link que expirará y que no puede ser alterado maliciosamente
              $verificationUrl = URL::temporarySignedRoute(
            'verification.verify', // La ruta web que procesará el clic
            now()->addMinutes(60), // La validez del enlace es de 60 minutos a partir de ahora
            [
                'id' => $notifiable->getKey(), // Obtiene el ID del usuario en base de datos
                'hash' => sha1($notifiable->getEmailForVerification()), // Obtiene el hash (código único) del email
            ]
        );

        /* Se construye el cuerpo y asunto del correo encadenando funciones */
        return (new MailMessage)
            ->subject('Verifica tu correo electrónico') // El asunto del email en la bandeja de entrada
            ->greeting('Hola ' . $notifiable->name) // El saludo personalizado dentro del email
            ->line('Gracias por registrarte en CashTrackr, tu cuenta ya esta lista solo debes confirmarla.') // Párrafo de introducción
            ->action('Confirmar Cuenta', $verificationUrl) // Botón azul con el enlace de verificación que generamos arriba
            ->line('Si no creaste esta cuenta, por favor ignora este correo.') // Mensaje de advertencia
            ->salutation('Saludos, CashTrackr'); // Despedida final
    }


}
