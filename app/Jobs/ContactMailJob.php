<?php

namespace App\Jobs;

use App\Mail\ContactMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class ContactMailJob implements ShouldQueue
{
    use Queueable;
    
    public $name , $email , $subject , $message;

    /**
     * Create a new job instance.
     */
    public function __construct($name , $email , $subject , $message)
    {
        $this->name = $name;
        $this->email = $email;
        $this->subject = $subject;
        $this->message = $message;
    }


    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to('mail@saviourdev.com')->send(new ContactMail($this->name, $this->email , $this->subject, $this->message));
    }
}
