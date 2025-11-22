<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_type',
        'user_id',
        'type',
        'title',
        'message',
        'data',
        'is_read',
        'read_at',
        'sender_type',
        'sender_id',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Get the user (doctor, hospital, or admin) this notification belongs to
     */
    public function user()
    {
        switch ($this->user_type) {
            case 'doctor':
                return $this->belongsTo(Doctor::class, 'user_id');
            case 'hospital':
                return $this->belongsTo(Hospital::class, 'user_id');
            case 'admin':
                return $this->belongsTo(Admin::class, 'user_id');
            default:
                return null;
        }
    }

    /**
     * Get the sender (doctor, hospital, or admin)
     */
    public function sender()
    {
        if (!$this->sender_type || !$this->sender_id) {
            return null;
        }

        switch ($this->sender_type) {
            case 'doctor':
                return $this->belongsTo(Doctor::class, 'sender_id');
            case 'hospital':
                return $this->belongsTo(Hospital::class, 'sender_id');
            case 'admin':
                return $this->belongsTo(Admin::class, 'sender_id');
            default:
                return null;
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead()
    {
        if (!$this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }
    }
}

