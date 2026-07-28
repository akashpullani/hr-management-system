<?php

namespace App\Services;

use App\Mail\LeaveAppliedMail;
use App\Mail\LeaveRejectedMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\LeaveApprovedMail;

//only reponsibility of this class is to send emails..
class MailService
{
    /**
     * Send leave applied notification to HR.
     */
    public function sendLeaveAppliedMail(
        
        object $leave
    ): void {

        Mail::to('akash@company.com')
            ->send(
                new LeaveAppliedMail($leave)  //creates a new mailable object.
            );
    }

    public function sendLeaveApprovedMail(
    string $email,
    object $leave
): void {

    Mail::to($email)
        ->send(
            new LeaveApprovedMail($leave)
        );
}
/**
 * Send leave rejected notification to employee.
 */
public function sendLeaveRejectedMail(
    string $email,
    object $leave
): void {

    Mail::to($email)
        ->send(
            new LeaveRejectedMail($leave)
        );
}

}