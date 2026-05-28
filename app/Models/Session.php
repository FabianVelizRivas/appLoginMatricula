<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    // 1. Desactiva los timestamps automáticos de Laravel para esta tabla
    public $timestamps = false; 

    // 2. Permite guardar los datos
    protected $fillable = ['user_agent', 'user_id', 'payload', 'last_activity']; 
}
