<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'Id_users';
    public $timestamps = false;

    protected $fillable = ['Username', 'Password', 'Role'];

    public function getAuthPassword()
    {
        return $this->Password;
    }
}