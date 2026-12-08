<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'email',
        'password',
        'role',
        'address',
        'province',
        'city',
        'district',
        'village',
        'address_description',
        'whatsapp',
        'map_url',
        'profile_image'
    ];

    protected $useTimestamps = true;
}
