<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdminUserCommand extends Command
{
    protected $signature = 'admin:create
        {--name= : Nama lengkap admin}
        {--email= : Alamat email admin}
        {--password= : Kata sandi admin (minimal 8 karakter)}';

    protected $description = 'Membuat akun admin pengelola Portal POLIBAN secara aman tanpa kredensial hardcoded';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama lengkap admin');
        $email = $this->option('email') ?: $this->ask('Alamat email admin');
        $password = $this->option('password') ?: $this->secret('Kata sandi admin (minimal 8 karakter)');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        // Password otomatis di-hash menggunakan cast 'hashed' pada model User
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $this->info("Akun admin berhasil dibuat: {$user->name} ({$user->email})");

        return self::SUCCESS;
    }
}
