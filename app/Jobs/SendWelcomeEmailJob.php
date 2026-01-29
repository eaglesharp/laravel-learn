<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $email;

    // Receive email address when creating job
    public function __construct($email)
    {
        $this->email = $email;
    }

    // Job execution (runs in background)
    public function handle(): void
    {
        Mail::raw("Welcome to our Laravel Training!", function ($message) {
            $message->to($this->email)
                    ->subject("Welcome Email");
        });
    }
}

