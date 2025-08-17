<?php

namespace App\Console\Commands;

use App\Mail\ContractExpiryReminder;
use App\Mail\TrainingReviewReminder;
use App\Models\TrainingReminder;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TrainingReview extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'training:review';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notification of training review 7 days after return.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $reminders = TrainingReminder::query()
            ->where('review_date', now()->format('Y-m-d'))
            ->get();

        if ($reminders->isNotEmpty()) {
            $users = User::all('firstname', 'lastname', 'email');

            foreach ($reminders as $reminder) {
                foreach ($users as $user) {
                    $this->send_email_to_user($user->email, $reminder);
                }
            }
        }
        return Command::SUCCESS;
    }

    public function send_email_to_user($email, TrainingReminder $reminder) {
        Mail::to($email)
            ->queue(new TrainingReviewReminder($reminder));
    }
}
