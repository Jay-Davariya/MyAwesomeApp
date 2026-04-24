<?php

namespace App\Console\Commands;

use App\Mail\MembershipExpiring;
use App\Models\Member;
use App\Services\WhatsAppService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendExpiryReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gym:send-reminders {--type=expiry : Type of reminder (expiry or payment)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email/WhatsApp reminders to members for membership expiry or due payments.';

    /**
     * Execute the console command.
     */
    public function handle(WhatsAppService $whatsapp)
    {
        $type = $this->option('type');

        if ($type === 'expiry') {
            $this->sendExpiryReminders($whatsapp);
        } elseif ($type === 'payment') {
            $this->sendPaymentDueReminders($whatsapp);
        }
    }

    /**
     * Handle Expiry Reminders
     */
    private function sendExpiryReminders(WhatsAppService $whatsapp)
    {
        $startDate = now()->toDateString();
        $endDate = now()->addDays(3)->toDateString();

        // Get members expiring in next 3 days
        $members = Member::active()
            ->with('gym')
            ->whereBetween('end_date', [$startDate, $endDate])
            ->get();

        foreach ($members as $member) {
            $gymName = $member->gym->name;
            $endDateStr = $member->end_date->format('M d, Y');
            $message = "Hi {$member->name}, your gym membership at {$gymName} expires on {$endDateStr}. Renew now to avoid interruption!";

            // 1. Email Reminder (Standard for all)
            if ($member->email) {
                Mail::to($member->email)->send(new MembershipExpiring($member));
            }

            // 2. WhatsApp Reminder (Pro Plan Feature)
            if ($member->gym->plan === 'pro' && $member->phone) {
                $whatsapp->sendMessage($member->phone, $message);
            }
        }

        $this->info("Handled " . count($members) . " expiry reminders.");
    }

    /**
     * Handle Payment Due Reminders (Concept/Basic)
     */
    private function sendPaymentDueReminders(WhatsAppService $whatsapp)
    {
        // This is a placeholder for members with outstanding balances
        // In a full implementation, you'd check a 'balance' column or unpaid invoices
        $this->warn("Payment due reminder logic is currently a placeholder for specific invoice implementations.");
    }
}
