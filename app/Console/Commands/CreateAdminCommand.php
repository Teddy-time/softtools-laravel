<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use function Laravel\Prompts\password;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create
        {email : Email address to log in with}
        {--name= : Display name (defaults to the part before @)}
        {--password= : Password (prompted when omitted)}';

    protected $description = 'Create an admin user, or give admin access to an existing user';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));

        if (Validator::make(['email' => $email], ['email' => ['required', 'email']])->fails()) {
            $this->error('Please provide a valid email address.');

            return self::FAILURE;
        }

        $password = $this->option('password') ?? password(
            label: 'Password',
            required: true,
            validate: fn (string $value) => strlen($value) < 12 ? 'Use at least 12 characters.' : null,
        );

        $user = User::query()->firstOrNew(['email' => $email]);
        $existed = $user->exists;

        $user->name = $this->option('name') ?: ($user->name ?: Str::before($email, '@'));
        $user->password = $password;
        $user->is_admin = true;
        $user->save();

        $this->info(($existed ? 'Granted admin access to ' : 'Created admin ').$email);
        $this->line('Log in at '.url((string) config('admin.path', 'admin')));

        return self::SUCCESS;
    }
}
