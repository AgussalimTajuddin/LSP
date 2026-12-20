<?php

namespace Tests\Feature\Console\Commands;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_an_admin_with_a_hashed_password(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Email administrator', 'admin@example.test')
            ->expectsQuestion('Nama administrator', 'LSP Administrator')
            ->expectsQuestion('Password (minimal 12 karakter)', 'Strong-Passphrase-123')
            ->expectsQuestion('Konfirmasi password', 'Strong-Passphrase-123')
            ->expectsOutput('Akun administrator berhasil disimpan.')
            ->assertExitCode(0);

        $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();

        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check('Strong-Passphrase-123', $admin->password));
    }

    public function test_command_rejects_a_short_password_without_creating_an_account(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Email administrator', 'admin@example.test')
            ->expectsQuestion('Nama administrator', 'LSP Administrator')
            ->expectsQuestion('Password (minimal 12 karakter)', 'short')
            ->expectsQuestion('Konfirmasi password', 'short')
            ->expectsOutput('Password harus minimal 12 karakter dan kedua password harus sama.')
            ->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'admin@example.test']);
    }
}
