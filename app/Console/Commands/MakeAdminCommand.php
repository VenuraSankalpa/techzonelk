<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MakeAdminCommand extends Command
{
    
    protected $signature = 'make:admin {email?} {--password=password} {--name=Admin}';

    
    protected $description = 'Create an admin user or make an existing user an admin';

    
    public function handle()
    {
        $email = $this->argument('email') ?? $this->ask('Enter admin email', 'admin@techzonelk.com');
        $name = $this->option('name');
        $password = $this->option('password');

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->role = 'admin';
            $user->save();
            $this->info("User {$email} has been updated to admin role!");
        } else {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
                'phone' => '0000000000',
                'address' => 'System Admin'
            ]);
            $this->info("Admin user created successfully!");
            $this->line("Email: {$email}");
            $this->line("Password: {$password}");
        }
    }
}
