<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QcmResultMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $score;
    public $correct;
    public $total;

    public function __construct($user, $score, $correct, $total)
    {
        $this->user = $user;
        $this->score = $score;
        $this->correct = $correct;
        $this->total = $total;
    }

    public function build()
    {
        return $this->subject('Résultat de votre test QCM')
            ->view('emails.qcm-result');
    }
}
