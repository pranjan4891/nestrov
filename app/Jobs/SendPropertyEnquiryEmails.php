<?php
namespace App\Jobs;

use App\Mail\AdminPropertyEnquiryMail;
use App\Mail\UserPropertyEnquiryMail;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPropertyEnquiryEmails implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $enquiry;

    public function __construct($enquiry)
    {
        $this->enquiry = $enquiry;
    }

    public function handle()
    {
        // Admin ko mail bhejna
        Mail::to('admin@yourdomain.com')->send(new AdminPropertyEnquiryMail($this->enquiry));

        // User ko confirmation mail bhejna
        Mail::to($this->enquiry->email)->send(new UserPropertyEnquiryMail($this->enquiry));
    }
}

