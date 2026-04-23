<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PollShipmentTracking extends Command
{
    protected $signature = 'orders:poll-tracking-legacy';
    protected $description = 'Deprecated legacy tracking command. Use orders:poll-tracking instead.';

    public function handle(): int
    {
        $this->warn('Command lama ini sudah tidak dipakai. Gunakan: php artisan orders:poll-tracking');
        return self::SUCCESS;
    }
}