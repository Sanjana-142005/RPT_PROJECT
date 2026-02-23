<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $users;
    public $randomPassword;

    public function __construct($users, $randomPassword)
    {
        $this->users = $users;
        $this->randomPassword = $randomPassword;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Account Password',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mails.user_password',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
