<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\WelcomeNotification;
use Illuminate\Console\Command;

class SendTestNotification extends Command
{
    protected $signature   = 'notify:test {--user= : Specific user ID, or omit for all users}';
    protected $description = 'Send a test notification to verify the bell icon works across all roles';

    public function handle(): void
    {
        $query = User::with('role');

        if ($id = $this->option('user')) {
            $query->where('id', $id);
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            $this->error('No users found.');
            return;
        }

        foreach ($users as $user) {
            $user->notify(new WelcomeNotification());
            $roleName = $user->role ? $user->role->name : 'no role';
            $this->line("  ✓ Sent to [{$roleName}] {$user->name} ({$user->email})");
        }

        $this->info("Done. {$users->count()} notification(s) sent.");
    }
}
