<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmailVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code;
    public $user;
    public $expiryMinutes;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $code, $expiryMinutes = 15)
    {
        $this->user = $user;
        $this->code = $code;
        $this->expiryMinutes = $expiryMinutes;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.verification')
            ->subject('Verifikasi Email Akun Al-Kutub')
            ->with([
                'userName' => $this->user->username,
                'code' => $this->code,
                'expiryMinutes' => $this->expiryMinutes,
            ]);
    }
}
