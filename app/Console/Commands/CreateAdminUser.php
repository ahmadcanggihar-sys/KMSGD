<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create
        {--name= : Display name for the administrator}
        {--email= : Login email address}';

    protected $description = 'Create or update a Filament administrator without storing credentials in source.';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Administrator name');
        $email = $this->option('email') ?: $this->ask('Administrator email');
        $password = $this->secret('Administrator password');

        try {
            Validator::make(
                ['name' => $name, 'email' => $email, 'password' => $password],
                [
                    'name' => ['required', 'string', 'max:255'],
                    'email' => ['required', 'email', 'max:255'],
                    'password' => ['required', 'string', 'min:12'],
                ],
            )->validate();
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $messages) {
                foreach ($messages as $message) {
                    $this->error($message);
                }
            }

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = $password;
        $user->email_verified_at ??= now();
        $user->save();
        $user->syncRoles(['super_admin']);

        $this->info("Administrator {$email} is ready for /admin.");

        return self::SUCCESS;
    }
}
