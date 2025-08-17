<?php

namespace App\Console\Commands;

use App\Mail\LicenseExpiryMail;
use App\Models\ILE;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class LicenseExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'license:expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'License expiry';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $iles = ILE::query()
            ->where('reminder_date', now()->format('Y-m-d'))
            ->where('status', 'pending')
            ->get();

        if ($iles->isNotEmpty()){
            $users = User::all('firstname', 'lastname', 'email');

            foreach ($iles as $ile) {
                foreach ($users as $user) {
                    $this->sendEmailsToUser($user->email, $ile);
                }
            }
        }
        return Command::SUCCESS;
    }

    public function sendEmailsToUser($email, ILE $ile)
    {
        Mail::to($email)
            ->queue(new LicenseExpiryMail($ile));
    }
}
