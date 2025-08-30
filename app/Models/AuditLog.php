<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    public $timestamps = false; // Only has created_at
    
    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'changes',
        'original_values',
        'context',
        'ip_address',
        'user_agent',
        'session_id',
        'created_at'
    ];

    protected $casts = [
        'changes' => 'array',
        'original_values' => 'array',
        'context' => 'array',
        'created_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}