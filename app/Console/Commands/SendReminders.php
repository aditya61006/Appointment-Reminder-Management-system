<?php

namespace App\Console\Commands;
use App\Models\Reminder;
use Illuminate\Console\Command;

class SendReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:send-reminder';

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
        $reminders = Reminder::where('status','pending')
        ->where('reminder_at','<=',now())
        ->with('appointment')->get();

        foreach($reminders as $reminder){
            $this->info('Reminder Id : '. $reminder->id);
            $this->info('customer : '. $reminder->appointment->customer_name);
                

        }   
    }
}
