<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CheckUsersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check all users and their admin status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('All users in the system:');
        $this->line('');
        
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->warn('No users found in the database.');
            return 0;
        }
        
        $headers = ['ID', 'Name', 'Email', 'Is Admin', 'Created At'];
        $rows = [];
        
        foreach ($users as $user) {
            $rows[] = [
                $user->id,
                $user->name,
                $user->email,
                $user->is_admin ? 'Yes' : 'No',
                $user->created_at->format('M j, Y H:i')
            ];
        }
        
        $this->table($headers, $rows);
        
        $adminCount = $users->where('is_admin', true)->count();
        $regularCount = $users->where('is_admin', false)->count();
        
        $this->line('');
        $this->info("Summary:");
        $this->line("Total users: {$users->count()}");
        $this->line("Admin users: {$adminCount}");
        $this->line("Regular users: {$regularCount}");
        
        return 0;
    }
}
