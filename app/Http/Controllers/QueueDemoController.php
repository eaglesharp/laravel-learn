<?php

namespace App\Http\Controllers;

use App\Jobs\SendWelcomeEmailJob;

use Illuminate\Http\Request;

class QueueDemoController extends Controller
{
    public function sendEmail()
    {
        // Dispatch Job to Queue
        SendWelcomeEmailJob::dispatch("test@gmail.com");

        return "Job dispatched! Email will send in background.";
    }
}
