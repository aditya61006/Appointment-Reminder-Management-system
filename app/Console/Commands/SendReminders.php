<?php

namespace App\Console\Commands;
use App\Models\Reminder;
use App\Services\TelegramService;
use Illuminate\Console\Command;

class SendReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(TelegramService $telegram)
    {
        $reminders = Reminder::where('status', 'pending')
            ->where('reminder_at', '<=', now())
            ->with('appointment')->get();
        $this->info('Due reminders found: ' . $reminders->count());
        foreach ($reminders as $reminder) {
            $appointment = $reminder->appointment;

                    // Reminder message 
            $message = "🔔 <b>APPOINTMENT REMINDER</b>\n\n      Hello! You have an upcoming appointment within \n      {$reminder->reminder_type}.\n\n"
                     . "👤 <b>Customer:</b> {$appointment->customer_name}\n"
                     . "📞 <b>Phone:</b> {$appointment->phone}\n"
                     ."📅 <b> Date:</b> {$appointment->appointment_date}\n"
                    ."⏰ <b> Time:</b> {$appointment->appointment_time}\n"
                    . "\n📝 <b>Description:</b> " .($appointment->description ?? 'Not provided') . "\n"
                    . "\nPlease be ready for your appointment.";


                    
            try {
                $chatId = config('services.telegram.chat_id');
                $response = $telegram->sendMessage($chatId, $message);

                if ($response['ok'] ?? false) {
                    $reminder->update([
                        'status' => 'sent',
                        'sent_at' => now()
                    ]);


                    $this->info("Reminder {$reminder->id} sent successfully.");
                } else {
                    $reminder->update([
                        'status' => 'failed',
                    ]);
                    $this->error("Reminder {$reminder->id} failed.");
                }

            } catch (\Throwable $th) {
                $reminder->update([
                    'status' => 'failed',
                ]);

                $this->error("Telegram error: " . $th->getMessage());
            }



        }
      return ;
    }
}
