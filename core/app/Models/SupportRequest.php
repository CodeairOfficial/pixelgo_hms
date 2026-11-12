<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * §28: a support report filed from the admin panel (bug or feature
 * request). Stored locally and emailed to the owner; the old vendor
 * server is out of the loop entirely.
 *
 * The admin reports view (admin.reports) renders req_type /
 * status_class / status_text — the shape the old vendor API used to
 * return. The accessors below keep those field names so the view
 * is unchanged.
 */
class SupportRequest extends Model
{
    protected $fillable = ['type', 'message', 'status'];

    protected $appends = ['req_type', 'status_class', 'status_text'];

    public function getReqTypeAttribute(): ?string
    {
        return $this->attributes['type'] ?? null;
    }

    public function getStatusClassAttribute(): string
    {
        $status = $this->attributes['status'] ?? 'pending';
        if ($status === 'resolved') {
            return 'success';
        }
        if ($status === 'pending') {
            return 'warning';
        }
        return 'secondary';
    }

    public function getStatusTextAttribute(): string
    {
        return ucfirst($this->attributes['status'] ?? 'pending');
    }
}
