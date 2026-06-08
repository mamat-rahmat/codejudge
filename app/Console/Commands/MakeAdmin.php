<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'make:admin {email}';
    protected $description = 'Grant admin privileges to a user by email';

    public function handle(): void
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (!$user) {
            $this->error('User not found.');
            return;
        }

        $user->update(['is_admin' => true]);
        $this->info("User {$user->email} is now an admin.");
    }
}
