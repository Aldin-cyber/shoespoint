<?php

namespace App\Models;

use CodeIgniter\Model;

class UserPreferenceModel extends Model
{
    protected $table = 'user_preferences';
    protected $primaryKey = 'user_id';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['user_id', 'theme', 'language'];
    protected $useTimestamps = true;
}
