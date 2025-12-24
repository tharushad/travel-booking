<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AuditLockBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'audit:lock-bookings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Lock bookings that ended more than 6 months ago for audit purposes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cutoffDate = Carbon::now()->subMonths(6);

        $bookings = Booking::where('status', 'completed')
            ->where('end_date', '<=', $cutoffDate)
            ->where('is_locked', false)
            ->get();

        $count = $bookings->count();

        if ($count > 0) {
            Booking::whereIn('id', $bookings->pluck('id'))
                ->update(['is_locked' => true]);

            $this->info("Successfully locked {$count} bookings for audit.");
        } else {
            $this->info("No bookings found to lock.");
        }
    }
}
