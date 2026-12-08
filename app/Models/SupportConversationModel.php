<?php

namespace App\Models;

use CodeIgniter\Model;

class SupportConversationModel extends Model
{
    protected $table = 'support_conversations';
    protected $primaryKey = 'id';
    protected $allowedFields = ['customer_id', 'subject', 'status'];
    protected $useTimestamps = true;
}
