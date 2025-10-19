<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ToggleAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:toggle-admin {email} {--status=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Toggle admin status for a user or set it explicitly';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $status = $this->option('status');
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email '{$email}' not found!");
            return 1;
        }
        
        if ($status !== null) {
            // Set explicit status
            $newStatus = in_array(strtolower($status), ['true', '1', 'yes', 'admin']);
            $user->update(['is_admin' => $newStatus]);
            
            $this->info("User '{$user->name}' admin status set to: " . ($newStatus ? 'Admin' : 'Regular User'));
        } else {
            // Toggle current status
            $newStatus = !$user->is_admin;
            $user->update(['is_admin' => $newStatus]);
            
            $this->info("User '{$user->name}' admin status toggled to: " . ($newStatus ? 'Admin' : 'Regular User'));
        }
        
        return 0;
    }
}
