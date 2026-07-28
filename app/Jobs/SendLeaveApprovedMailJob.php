<?php

namespace App\Jobs;

use App\Services\MailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendLeaveApprovedMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private string $email;
    private object $leave;

    /**
     * Create a new job instance.
     */
    public function __construct(
        string $email,
        object $leave
    ) {
        $this->email = $email;
        $this->leave = $leave;
    }

    /**
     * Execute the job.
     */
    public function handle(
        MailService $mailService
    ): void {

        $mailService->sendLeaveApprovedMail(
            $this->email,
            $this->leave
        );
    }
}