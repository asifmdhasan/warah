<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $user = User::where('email', $email)->first();
        if (!$user) {
            $this->error('No registered user was found for '.$email.'. Register first, then run this command.');
            return self::FAILURE;
        }
        if (!$this->confirm('Grant admin access to '.$user->email.'?')) return self::SUCCESS;
        $user->update(['is_admin' => true]);
        $this->info('Admin access granted.');
        return self::SUCCESS;
    }

    protected $signature = 'admin:make {email : Email of an existing registered user}';
}
