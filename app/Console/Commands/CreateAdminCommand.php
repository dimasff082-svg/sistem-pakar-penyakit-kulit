<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create-admin
                            {email? : Email address of the admin/expert}
                            {--name= : Name of the admin}
                            {--password= : Password for the admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Provision a secure ADMIN_PAKAR account (no public registration)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->argument('email') ?? $this->ask('Masukkan email admin/pakar:');
        $name = $this->option('name') ?? $this->ask('Masukkan nama lengkap admin/pakar:', 'Admin Pakar Medis');
        $password = $this->option('password') ?? $this->secret('Masukkan kata sandi aman:');

        $validator = Validator::make([
            'email' => $email,
            'name' => $name,
            'password' => $password,
        ], [
            'email' => ['required', 'email', 'unique:users,email'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return Command::FAILURE;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => Role::AdminPakar,
        ]);

        $this->info("✓ Akun ADMIN_PAKAR berhasil dibuat untuk: {$user->email} (ID: {$user->id})");

        return Command::SUCCESS;
    }
}
