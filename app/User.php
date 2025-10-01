<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public static function add($data = []) {
        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = isset($data['phone']) ? $data['phone'] : '';
        $user->status = 1;
        $user->password = $data['password'];
        $user->register_ip = $_SERVER['REMOTE_ADDR'];
        $user->register_device = $_SERVER['HTTP_USER_AGENT'];
        $user->save();
        
        return $user;
    }

    public static function updateData($id, $data = []) {
        $user = User::find($id);
        $user->name = $data['name'];
        $user->fullname = $data['fullname'];
        $user->email = isset($data['email']) ? $data['email'] : $user->email;
        $user->phone = isset($data['phone']) ? $data['phone'] : $user->phone;
        $user->status= 1;
        $user->avatar = isset($data['avatar']) ? $data['avatar'] : $user->avatar;
        $user->white_list = isset($data['white_list']) ? $data['white_list'] : '';
        $user->save();
        
        return $user;
    }

    public static function updatePassword($id, $data = []) {
        $user = User::find($id);
        $user->password = $data['password'];
        $user->save();
        
        return $user;
    }
}
