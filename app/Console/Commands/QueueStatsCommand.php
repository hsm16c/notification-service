<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class QueueStatsCommand extends Command
{
    protected $signature = 'queue:stats';
    protected $description = 'Afficher les statistiques des queues';

    public function handle(): void
    {
        $pendingJobs = DB::table('jobs')->count();
        $failedJobs = DB::table('failed_jobs')->count();

        $this->info("📊 Statistiques des Queues");
        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->line("⏳ Jobs en attente : {$pendingJobs}");
        $this->line("❌ Jobs échoués   : {$failedJobs}");
        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
    }
}
