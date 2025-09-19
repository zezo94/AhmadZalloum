<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public array $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    public function build()
    {
        return $this->subject('New Contact Message from '.$this->payload['name'])
            ->replyTo($this->payload['email'], $this->payload['name'])
            ->view('emails.contact_message')
            ->with(['data' => $this->payload]);
    }
}
