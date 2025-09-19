<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class DeletionRequest extends Model
{
    protected $fillable = [
        'requester_id','approver_id',
        'subject_type','subject_id',
        'status','reason','message','meta',
        'approved_at','rejected_at',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function requester() { return $this->belongsTo(User::class, 'requester_id'); }
    public function approver()  { return $this->belongsTo(User::class, 'approver_id'); }

    public function subject(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'subject_type', 'subject_id');
    }

    public function scopePending($q) {
        return $q->where('status','pending');
    }
}
