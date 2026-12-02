<?php

namespace App\Mail;

use App\Models\Equipo;
use App\Models\Partido;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RecordatorioPartido extends Mailable
{
    // Recibe: el partido que se recuerda y el equipo del capitán que recibe el correo.
    public function __construct(public Partido $partido, public Equipo $equipo) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Recordatorio de partido · '.$this->partido->torneo->nombre);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.recordatorio');
    }
}
