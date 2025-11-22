<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\JobSession;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Log;

class AutoRejectExpiredCheckIns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check-in:auto-reject';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto-reject applications that have not checked in (DISABLED - no time restriction)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Auto-rejection check is disabled. No time restrictions on check-in.');
        
        // Command is disabled - no time restrictions
        return 0;
        
        /* DISABLED - No time restrictions
        $this->info('Starting auto-rejection check...');

        // Find sessions that were approved more than 1 hour ago and haven't checked in
        $expiredSessions = JobSession::whereNotNull('approved_at')
            ->whereNull('check_in_time')
            ->where('status', 'scheduled')
            ->whereRaw('TIMESTAMPDIFF(MINUTE, approved_at, NOW()) > 60')
            ->with(['jobRequirement', 'doctor'])
            ->get();

        $rejectedCount = 0;

        foreach ($expiredSessions as $session) {
            // Find the application
            $application = JobApplication::where('job_requirement_id', $session->job_requirement_id)
                ->where('doctor_id', $session->doctor_id)
                ->where('status', 'selected')
                ->first();

            if ($application) {
                // Reject application
                $application->update(['status' => 'rejected']);
                
                // Update session status
                $session->update(['status' => 'cancelled']);

                // Create notification
                \App\Models\Notification::create([
                    'user_type' => 'doctor',
                    'user_id' => $session->doctor_id,
                    'type' => 'application_rejected',
                    'title' => 'Application Auto-Rejected',
                    'message' => "Your application was automatically rejected because you didn't check in within 1 hour",
                    'data' => [
                        'job_requirement_id' => $session->job_requirement_id,
                        'job_session_id' => $session->id,
                        'reason' => 'Check-in timeout (1 hour)',
                    ],
                    'sender_type' => 'system',
                ]);

                $rejectedCount++;
                
                Log::info("Auto-rejected application {$application->id} for session {$session->id} - Check-in timeout");
            }
        }

        $this->info("Auto-rejection complete. Rejected {$rejectedCount} application(s).");

        return 0;
        */
    }
}



