<?php

namespace App\Console\Commands;

use App\Models\User;
use App\UserRole;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('app:create-admin-user')]
#[Description('Create a GIZIMOO administrator without a default password.')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $name = $this->ask('Nama administrator');
        $email = $this->ask('Email administrator');
        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
            ],
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Kata sandi administrator (minimal 12 karakter)');

        if (! is_string($password) || mb_strlen($password) < 12) {
            $this->error('Kata sandi harus memiliki minimal 12 karakter.');

            return self::FAILURE;
        }

        if ($password !== $this->secret('Ulangi kata sandi')) {
            $this->error('Konfirmasi kata sandi tidak cocok.');

            return self::FAILURE;
        }

        User::updateOrCreate(['email' => $email], [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => UserRole::Admin->value,
            'posyandu_id' => null,
        ]);

        $this->info('Akun administrator berhasil dibuat atau diperbarui.');

        return self::SUCCESS;
    }
}
