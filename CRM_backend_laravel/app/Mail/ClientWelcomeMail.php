<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ClientWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public $client,
        public $user,
        public $password
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bienvenue sur NexaCRM — Vos accès client',
        );
    }

     public function content(): Content
    {
        return new Content(
            view: 'emails.client-welcome',
            with: [
                'clientName'  => trim($this->client->client_import_first_name . ' ' . $this->client->client_import_last_name),
                'company'     => $this->client->client_company_name,
                'email'       => $this->user->email,
                'password'    => $this->password,
                'portalUrl'   => config('app.url') . '/client/login',
            ]
        );
    }
}
