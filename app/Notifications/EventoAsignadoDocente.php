<?php

namespace App\Notifications;

use App\Models\Consulta;
use App\Models\Evento;
use Illuminate\Bus\Queueable;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class EventoAsignadoDocente extends Notification implements ShouldBroadcastNow
{
    use Queueable;

    public Evento|Consulta $recurso;
    public bool $esRespuesta;
    public ?int $usuarioDestinoId;

    public function __construct(Evento|Consulta $recurso, bool $esRespuesta = false, ?int $usuarioDestinoId = null)
    {
        $this->recurso = $recurso;
        $this->esRespuesta = $esRespuesta;
        $this->usuarioDestinoId = $usuarioDestinoId;
    }

    /**
     * Guarda en BD (bandeja de entrada) Y transmite por WebSocket (en vivo).
     */
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase(object $notifiable): array
    {
        if ($this->recurso instanceof Consulta) {
            $mensaje = $this->esRespuesta
                ? "Nuevo mensaje de {$this->recurso->nombre_consultante} en la consulta {$this->recurso->codigo_seguimiento}: \"{$this->recurso->asunto}\"."
                : "Se te asignó una nueva consulta ({$this->recurso->codigo_seguimiento}) de {$this->recurso->nombre_consultante}: \"{$this->recurso->asunto}\".";

            return [
                'tipo'         => 'consulta',
                'titulo_toast' => $this->esRespuesta ? '💬 Respuesta de Familia' : '💬 Nueva Consulta Asignada',
                'boton_texto'  => 'Ir a Consultas',
                'consulta_id'  => $this->recurso->id_consulta,
                'codigo'       => $this->recurso->codigo_seguimiento,
                'mensaje'      => $mensaje,
                'url'          => route('panel.consultas.index'),
            ];
        }

        return [
            'tipo'         => 'evento',
            'titulo_toast' => '📌 Nueva Asignación de Evento',
            'boton_texto'  => 'Ver en Calendario',
            'evento_id'    => $this->recurso->id_evento,
            'titulo'       => $this->recurso->titulo,
            'fecha'        => $this->recurso->fecha->format('d/m/Y'),
            'hora_inicio'  => $this->recurso->hora_inicio ? substr($this->recurso->hora_inicio, 0, 5) : null,
            'lugar'        => $this->recurso->lugar,
            'mensaje'      => "Se te asignó como docente encargado/a del evento interno: \"{$this->recurso->titulo}\" para el {$this->recurso->fecha->format('d/m/Y')}.",
            'url'          => route('admin.eventos.index'),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toDatabase($notifiable));
    }

    public function broadcastOn(): array
    {
        $destinoId = $this->usuarioDestinoId ?? ($this->recurso instanceof Consulta
            ? $this->recurso->fk_id_usuario
            : $this->recurso->fk_docente_encargado);

        return [
            new PrivateChannel('docente.' . $destinoId),
        ];
    }
}