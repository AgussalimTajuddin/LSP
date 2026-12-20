<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create or update an administrator account';

    public function handle(): int
    {
        $email = trim((string) $this->ask('Email administrator'));
        $name = trim((string) $this->ask('Nama administrator'));
        $password = (string) $this->secret('Password (minimal 12 karakter)');
        $confirmation = (string) $this->secret('Konfirmasi password');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Alamat email tidak valid.');

            return self::FAILURE;
        }

        if (mb_strlen($name) < 2) {
            $this->error('Nama administrator wajib diisi.');

            return self::FAILURE;
        }

        if (mb_strlen($password) < 12 || $password !== $confirmation) {
            $this->error('Password harus minimal 12 karakter dan kedua password harus sama.');

            return self::FAILURE;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'is_admin' => true,
            ],
        );

        $this->info('Akun administrator berhasil disimpan.');

        return self::SUCCESS;
    }
}
