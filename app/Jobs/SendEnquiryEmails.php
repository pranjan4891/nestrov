<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Mail\AdminEnquiryMail;
use App\Mail\UserThankYouMail;
use Illuminate\Support\Facades\Mail;

class SendEnquiryEmails implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to('admin@yourwebsite.com')->send(new AdminEnquiryMail($this->details));
    
        Mail::to($this->details['email'])->send(new UserThankYouMail($this->details));
    }
}
