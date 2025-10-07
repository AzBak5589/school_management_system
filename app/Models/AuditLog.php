<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'audit_logs';

    protected $fillable = [
        'request_id', 'user_id', 'user_role', 'action', 'model_type', 'model_id',
        'before', 'after', 'ip', 'user_agent'
    ];

    protected $casts = [
        'before' => 'array',
        'after' => 'array',
    ];
}
