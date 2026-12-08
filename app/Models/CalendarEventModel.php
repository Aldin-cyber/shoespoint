<?php

namespace App\Models;

use CodeIgniter\Model;

class CalendarEventModel extends Model
{
    protected $table = 'calendar_events';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title',
        'description',
        'start_at',
        'end_at',
        'created_by',
    ];
    protected $useTimestamps = true;
}
