<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Mail\AdminContactMail;
use App\Mail\UserContactMail;
use Mail;

class SendContactMailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public $data;
    public function __construct($data) {
         $this->data = $data; 
         }

    /**
     * Execute the job.
     */
    public function handle() {
    Mail::to('admin@yourdomain.com')->send(new AdminContactMail($this->data));
    Mail::to($this->data['email'])->send(new UserContactMail($this->data));
}
}
