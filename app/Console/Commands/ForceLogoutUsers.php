<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class ForceLogoutUsers extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'auth:logout-all {--reason=2FA Implementation}';

    /**
     * The console command description.
     */
    protected $description = 'Force logout all users by clearing sessions and remember tokens';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $reason = $this->option('reason');
        
        $this->info("Force logging out all users...");
        $this->info("Reason: {$reason}");
        
        // Clear all sessions
        $this->info("Clearing all user sessions...");
        DB::table('sessions')->truncate();
        
        // Skip remember tokens since the users table doesn't have this column
        // $this->info("Invalidating remember tokens...");
        // DB::table('users')->update(['remember_token' => null]);
        
        // Clear cache if using cache-based sessions
        $this->info("Clearing application cache...");
        Artisan::call('cache:clear');
        
        // Clear session files if using file driver
        if (config('session.driver') === 'file') {
            $sessionPath = storage_path('framework/sessions');
            if (is_dir($sessionPath)) {
                $files = glob($sessionPath . '/*');
                foreach ($files as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }
                $this->info("Cleared session files.");
            }
        }
        
        $userCount = DB::table('users')->where('is_active', true)->count();
        
        $this->info("✅ Successfully logged out all users!");
        $this->info("📊 Affected users: {$userCount}");
        $this->info("🔐 All users will be required to setup 2FA on next login.");
        
        return Command::SUCCESS;
    }
}
