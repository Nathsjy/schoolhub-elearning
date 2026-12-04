<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

#[Signature('schoolhub:create-admin {--name= : Full name of the administrator} {--email= : Administrator email address} {--password= : Password (minimum 12 characters)}')]
#[Description('Create an Administrator account securely without seeding demo credentials')]
class CreateAdminCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = (string) ($this->option('name') ?: $this->ask('Administrator name', 'Administrator SchoolHub'));
        $email = (string) ($this->option('email') ?: $this->ask('Administrator email'));
        $password = (string) ($this->option('password') ?: $this->secret('Password (minimum 12 characters)'));

        $validator = Validator::make([
            'name' => trim($name),
            'email' => strtolower(trim($email)),
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $validated = $validator->validated();

        foreach (['admin', 'teacher', 'student'] as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        $user->assignRole('admin');

        $this->info("Administrator account created for {$user->email}.");

        return self::SUCCESS;
    }
}
