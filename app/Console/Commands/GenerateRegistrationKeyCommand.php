<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RegistrationKey;

class GenerateRegistrationKeyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'key:generate {--days= : Number of days until expiration}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a new registration key';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $expiresAt = $days ? now()->addDays((int) $days) : null;

        $key = RegistrationKey::create([
            'key' => RegistrationKey::generateKey(),
            'generated_by' => 'Console',
            'expires_at' => $expiresAt,
        ]);

        $this->info("Registration key generated successfully!");
        $this->line("Key: {$key->key}");
        
        if ($expiresAt) {
            $this->line("Expires: {$expiresAt->format('M j, Y H:i')}");
        } else {
            $this->line("Expires: Never");
        }
        
        return 0;
    }
}
