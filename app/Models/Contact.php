<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use App\Notifications\SendEmailNotification;

class Contact extends Model
{
    
    use Notifiable;
     protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        
    ];
}
