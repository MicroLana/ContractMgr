<?php

namespace App\Console\Commands;

use App\Mail\ContractExpiryReminder;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ContractExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notification to user about contract expiry';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
       // get all events for the current date
        $reminders = Reminder::query()
            ->where('reminder_date', now()->format('Y-m-d'))
            ->where('status', 'pending')
            ->where('category', 'Contract')
            ->get();

        if ($reminders->isNotEmpty()){
            $users = User::all('firstname', 'lastname', 'email');

            foreach ($reminders as $reminder) {
                foreach ($users as $user) {
                    $this->sendEmailsToUser($user->email, $reminder);
                }
            }
        }
        return Command::SUCCESS;
    }

    public function sendEmailsToUser($email, Reminder $reminder)
    {
        Mail::to($email)
            ->queue(new ContractExpiryReminder($reminder));
    }
}
