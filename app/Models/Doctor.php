<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Doctor extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        // Basic Details
        'name',
        'phone_number',
        'email',
        'password',
        'profile_photo',
        'verification_status',
        'verification_notes',
        'verified_at',
        'verified_by',

        // Professional Details
        'professional_achievements',
        'medical_council_reg_no',
        'qualifications',
        'specialization', // Keep for backward compatibility
        'department_id', // New: Department reference
        'experience',
        'current_hospital',
        'current_location',
        'preferred_work_type',
        'preferred_location',

        // Uploaded Documents
        'degree_certificate',
        'id_proof',
        'medical_registration_certificate',

        // Live Location Tracking
        'current_latitude',
        'current_longitude',
        'location_updated_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get all job applications by this doctor
     */
    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * Get all job sessions for this doctor
     */
    public function jobSessions()
    {
        return $this->hasMany(JobSession::class);
    }

    /**
     * Get all payments received by this doctor
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get all ratings received by this doctor
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'doctor_id');
    }

    /**
     * Get hospital ratings only (ratings from hospitals)
     */
    public function hospitalRatings()
    {
        return $this->hasMany(Rating::class, 'doctor_id')
            ->where('rated_by', 'hospital');
    }

    /**
     * Calculate and get average rating from all hospitals
     * This method ensures consistent rating calculation across the application
     * 
     * @return array ['average_rating' => float, 'total_ratings' => int]
     */
    public function getRatingStats()
    {
        // Get all ratings from hospitals only
        $ratings = $this->hospitalRatings()->get();
        
        $totalRatings = $ratings->count();
        
        if ($totalRatings > 0) {
            // Calculate average rating with proper precision
            $sum = $ratings->sum('rating');
            $average = $sum / $totalRatings;
            
            // Round to 1 decimal place for display
            $averageRating = round($average, 1);
            
            // Ensure average is between 0 and 5
            $averageRating = max(0, min(5, $averageRating));
        } else {
            $averageRating = 0.0;
        }
        
        return [
            'average_rating' => $averageRating,
            'total_ratings' => $totalRatings,
        ];
    }

    /**
     * Get all attendance records for this doctor
     */
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get all disputes involving this doctor
     */
    public function disputes()
    {
        return $this->hasMany(Dispute::class);
    }

    /**
     * Get the doctor's wallet
     */
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    /**
     * Get notifications for this doctor
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id')
            ->where('user_type', 'doctor')
            ->orderBy('created_at', 'desc');
    }

    /**
     * Get unread notifications count
     */
    public function unreadNotificationsCount()
    {
        return $this->notifications()->where('is_read', false)->count();
    }

    /**
     * Get the admin who verified this doctor
     */
    public function verifiedBy()
    {
        return $this->belongsTo(Admin::class, 'verified_by');
    }

    /**
     * Get the department this doctor belongs to
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Check if doctor is verified (approved)
     */
    public function isVerified(): bool
    {
        return $this->verification_status === 'approved';
    }

    /**
     * Check if doctor verification is pending
     */
    public function isPendingVerification(): bool
    {
        return $this->verification_status === 'pending';
    }

    /**
     * Check if doctor verification is rejected
     */
    public function isRejected(): bool
    {
        return $this->verification_status === 'rejected';
    }
}
