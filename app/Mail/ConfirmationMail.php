<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    // 1. نعرف متغير لاستقبال بيانات العميل
    public $data;

    public function __construct($data)
    {
        // 2. نخزن البيانات القادمة من الـ Controller
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
           
            subject: 'تم استلام طلبك بنجاح - ArchPro',
        );
    }

    public function content(): Content
    {
        return new Content(

            view: 'emails.confirmation',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
