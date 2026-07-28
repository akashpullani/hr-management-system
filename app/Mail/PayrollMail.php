<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PayrollMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        private object $payroll,
        private string $attachmentPath
    ) {
    }

    public function build(): self
    {
        return $this

            ->subject(
                sprintf(
                    'Salary Slip - %02d/%d',
                    $this->payroll->month,
                    $this->payroll->year
                )
            )

            ->view(
                'emails.payroll'
            )

            ->with([
                'payroll' => $this->payroll
            ])

            ->attach(
                $this->attachmentPath,
                [
                    'as' => sprintf(
                        'Salary_Slip_%02d_%d.xlsx',
                        $this->payroll->month,
                        $this->payroll->year
                    ),
                    'mime' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                ]
            );
    }
}