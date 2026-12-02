<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:create', function () {
    $name = trim((string) $this->ask('Nome do administrador'));
    $email = strtolower(trim((string) $this->ask('E-mail do administrador')));

    if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Indique um nome e um e-mail válidos.');
        return 1;
    }

    if (User::where('email', $email)->exists()) {
        $this->error('Já existe uma conta com este e-mail.');
        return 1;
    }

    $password = (string) $this->secret('Palavra-passe (mínimo 12 caracteres)');
    $confirmation = (string) $this->secret('Confirmar palavra-passe');

    if (strlen($password) < 12 || $password !== $confirmation) {
        $this->error('A palavra-passe deve ter pelo menos 12 caracteres e coincidir com a confirmação.');
        return 1;
    }

    User::create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
        'role' => 'admin',
        'status' => 'ativo',
    ]);

    $this->info('Conta de administrador criada. Aceda a /login para entrar.');
    return 0;
})->purpose('Criar uma conta de administrador com palavra-passe oculta');
