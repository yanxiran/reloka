<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'identifier', 'type', 'name', 'email', 'phone', 'avatar',
        'password', 'password_changed_at', 'email_verified_at',
        'username', 'birthdate', 'city', 'gender', 'bio',
        'notif_order', 'notif_promo', 'notif_wa', 'is_public',
    ];
    protected $useTimestamps = true;
}