<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\SendMail;
use Mail;

class EmailController extends Controller{
    public function sendEmail(){
    	Mail::to('trungtv@kdata.vn')->send(new SendMail('Trung', '0962182314'));
    	// Mail::to('trungtv@kdata.vn')->bcc([env('EMAIL_SUPPORT')])->send(new SendMail('Trung', '0962182314'));
    }
}
