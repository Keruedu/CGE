<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $username;
    protected $phone;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($username,$phone)
    {
        $this->username = $username;
        $this->phone = $phone;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Gửi mail để test';
        $array_value = [
            'username'=>$this->username,
            'phone'=>$this->phone,
        ];
        return $this->markdown('email.send-mail')->subject($subject)->with($array_value);
    }
}
