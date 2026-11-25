<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Database\Seeders\JournalKnowledgeSeeder;
use Illuminate\Console\Command;

class SeedJournalBaselineCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:journal-baseline';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed exact journal baseline data: 5 diseases, 19 symptoms, 5 rules, 19 conditions';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Seeding journal baseline knowledge (Ni Wayan Priscila Yuni Praditya et al., 2025)...');

        $seeder = new JournalKnowledgeSeeder();
        $seeder->run();

        $this->info('✓ Baseline seed completed successfully: 5 diseases, 19 symptoms, 5 rules, 19 conditions.');

        return Command::SUCCESS;
    }
}
