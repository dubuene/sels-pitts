<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {login : Username or email used to sign in} {--name=Admin} {--password= : Prompted for if omitted}';

    protected $description = 'Create (or promote) an administrator account for the dashboard';

    public function handle(): int
    {
        $login = (string) $this->argument('login');
        $password = $this->option('password') ?: $this->secret('Password');

        if (blank($password)) {
            $this->error('A password is required.');

            return self::FAILURE;
        }

        if (! app()->isLocal() && strlen($password) < 12) {
            $this->error('Outside the local environment the admin password must be at least 12 characters.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $login]);
        $user->name = $user->exists ? $user->name : $this->option('name');
        $user->password = $password;
        $user->email_verified_at ??= now();
        $user->is_admin = true;
        $user->save();

        $this->info("Admin ready: {$login}");

        return self::SUCCESS;
    }
}
