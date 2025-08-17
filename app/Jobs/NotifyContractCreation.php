<?php

namespace App\Jobs;

use App\Mail\ContractCreation;
use App\Models\Contract;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class NotifyContractCreation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $contract;
    public $emails;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Contract $contract, $emails)
    {
        $this->contract = $contract;
        $this->emails = $emails;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        foreach ($this->emails as $email) {
            Mail::to($email)
                ->queue(new ContractCreation($this->contract));
        }
    }
}
