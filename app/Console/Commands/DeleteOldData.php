<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Aspiration;

#[Signature('app:delete-old-data')]
#[Description('Command description')]
class DeleteOldData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $deleted = Aspiration::where('created_at', '<', now()->subDays(30))->delete();
        $this->info("Deleted {$deleted} old aspirations.");
    }
}
