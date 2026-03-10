<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Coupon;
use Carbon\Carbon;

class DeleteExpiredCoupons extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'coupons:delete-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete coupons whose expiry date has passed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        $expired = Coupon::whereNotNull('expires_at')
            ->where('expires_at', '<', $now)
            ->get();

        $count = $expired->count();

        if ($count === 0) {
            $this->info('No expired coupons found.');
            return 0;
        }

        // Delete expired coupons
        Coupon::whereNotNull('expires_at')
            ->where('expires_at', '<', $now)
            ->delete();

        $this->info("Deleted {$count} expired coupon(s).");
        return 0;
    }
}
