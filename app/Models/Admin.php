<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $primaryKey = 'id_admin';
    
    // Nonaktifkan timestamps karena di file migration admin Anda tidak ada $table->timestamps()
    public $timestamps = false; 

    protected $fillable = [
        'nama', 
        'username', 
        'password'
    ];

    protected $hidden = [
        'password'
    ];
}