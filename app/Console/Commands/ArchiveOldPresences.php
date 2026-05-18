<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Presence;

class ArchiveOldPresences extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:archive-old-presences';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Archive les présences après 24h';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Presence::where('created_at', '<', Carbon::now()->subHours(24))
            ->delete(); // 🔥 soft delete = archive

        $this->info('Présences archivées avec succès');
    }
}
