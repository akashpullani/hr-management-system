<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\MailService;

class SendLeaveAppliedMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private object $leave;

    /**
     * Create a new job instance.
     */
    public function __construct(
    object $leave
)
{
    $this->leave = $leave;
}

    /**
     * Execute the job.
     */
    public function handle(
    MailService $mailService
): void {

    $mailService->sendLeaveAppliedMail(
        $this->leave
    );
}
}
