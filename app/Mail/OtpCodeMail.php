<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code;
    public $subject; // Ajoute cette propriété

    public function __construct($code, $subject = 'Votre code de vérification')
    {
        $this->code = $code;
        $this->subject = $subject;
    }

    public function build()
    {
        return $this->subject($this->subject)
            ->view('emails.otp-code');
    }
}
