<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class GenerateEmployeeSendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $emailAddress;
    protected $mailBody;


    /**
     * Create a new job instance.
     */
    public function __construct($emailAddress, $mailBody)
    {
        //
        $this->emailAddress = $emailAddress;
        $this->mailBody = $mailBody;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        Mail::raw($this->mailBody, function ($message) {
            $message->to($this->emailAddress)
                ->subject('Your HRIS Account');
        });
        write_log('email sent to ' . $this->emailAddress);
    }
}
