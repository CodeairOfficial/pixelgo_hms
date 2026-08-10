<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    protected $table = 'contact_submissions';

    protected $guarded = ['id'];

    protected $casts = [
        'status' => 'integer',
        'replied_at' => 'datetime',
    ];

    public function scopeUnread($query)
    {
        return $query->where('status', 0);
    }

    public function scopeRead($query)
    {
        return $query->where('status', 1);
    }

    public function scopeReplied($query)
    {
        return $query->where('status', 2);
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->status === 0) {
            return '<span class="badge badge--warning">Unread</span>';
        } elseif ($this->status === 1) {
            return '<span class="badge badge--info">Read</span>';
        } elseif ($this->status === 2) {
            return '<span class="badge badge--success">Replied</span>';
        }
        return '<span class="badge badge--secondary">Unknown</span>';
    }
}
