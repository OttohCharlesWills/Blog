<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;

class NoticeMail extends Mailable
{
    public function __construct(public string $heading, public string $text,
        public string $link, public string $button, public ?string $unsubscribe = null) {}

    public function build()
    {
        return $this->subject($this->heading)->view('emails.notice');
    }
}