<?php

namespace App\Models;

use CodeIgniter\Model;

class SupportMessageModel extends Model
{
    protected $table = 'support_messages';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'conversation_id',
        'sender_id',
        'sender_role',
        'body',
        'read_at',
    ];
    protected $useTimestamps = true;
}
