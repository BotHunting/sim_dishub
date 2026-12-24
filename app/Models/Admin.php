<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';

    public $timestamps = false;

    protected $fillable = ['nip', 'nama', 'username', 'password', 'rules'];

    protected $hidden = ['password'];

    public function isKepala(): bool
    {
        return $this->rules === 'Kepala';
    }
}
