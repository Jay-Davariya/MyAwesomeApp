<?php

namespace App\Console\Commands;

use App\Models\Member;
use Illuminate\Console\Command;

class UpdateMemberStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gym:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Transition active members to expired status if their end_date has passed.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now()->toDateString();

        $count = Member::active()
            ->where('end_date', '<', $today)
            ->update(['status' => 'expired']);

        $this->info("Successfully updated {$count} members to expired status.");
    }
}
