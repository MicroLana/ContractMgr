<?php

namespace App\Console\Commands;

use App\Mail\LoanPaymentReminder;
use App\Models\LoanReminder;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class LoanPaymentDue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notification for loan monthly repayment due.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $reminders = LoanReminder::query()
            ->where('reminder_date', now()->format('Y-m-d'))
            ->where('status', 'pending')
            ->get();

        if ($reminders->isNotEmpty()) {
            $users = User::where('department', 'like', '%Finance%')
                ->get();

            foreach ($reminders as $reminder) {
                foreach ($users as $user) {
                    $this->sendLoanReminder($user, $reminder);
                    $reminder->update(['status' => 'paid']);
                }
            }
        }

        return Command::SUCCESS;
    }

    public function sendLoanReminder($email, LoanReminder $reminder)
    {
        Mail::to($email)
            ->queue(new LoanPaymentReminder($reminder));
    }
}
