<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPassUser extends Mailable
{
    use Queueable, SerializesModels;
    protected $link;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($link)
    {
        $this->link = $link;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Khôi phục mật khẩu';
        $array_value = [
            'link'=>$this->link
        ];
        return $this->markdown('email.reset-pass-user')->subject($subject)->with($array_value);
    }
}
