<?php

namespace App\Console\Commands;

use App\Mail\SendToGroup;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class mailsender extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:mailsender';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $subject = 'title';
        $body = 'Testです。';

        Mail::to(config('app.admin_email'))->send(new SendToGroup($body, $subject));
        return 'sent successfully';
    }
}
