<?php

namespace App\Console\Commands;

use App\Mail\InvoiceRequestReminder;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InvoiceReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:invoice';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notification for invoicing a customer';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $reminders = Reminder::query()
            ->where('reminder_date', now()->format('Y-m-d'))
            ->where('status', 'pending')
            ->where('category', 'Invoice')
            ->get();

        if ($reminders->isNotEmpty()){
            $users = User::where('department', 'like', '%Finance%')
                ->get();

            foreach ($reminders as $reminder) {
                foreach ($users as $user) {
                    $this->sendInvoiceReminder($user->email, $reminder);
                    $reminder->update([
                        'status' => 'Completed'
                    ]);
                }
            }
        }

        return Command::SUCCESS;
    }

    public function sendInvoiceReminder($email, Reminder $reminder)
    {
        Mail::to($email)
            ->queue(new InvoiceRequestReminder($reminder));
    }
}
