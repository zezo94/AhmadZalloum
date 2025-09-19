<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActivityLog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id','session_id','ip','user_agent',
        'method','path','route_name','status','is_api',
        'action','subject_type','subject_id','message','properties',
        'referer','latency_ms','token_id','token_name',
    ];

    protected $casts = [
        'properties' => 'array',
        'is_api'     => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',

    ];

    public function user(){ return $this->belongsTo(User::class); }
    public function subject(){ return $this->morphTo(null, 'subject_type', 'subject_id'); }
}
