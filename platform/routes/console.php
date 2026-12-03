<?php

use App\Models\User;
use App\Support\ResendInboundMessageImporter;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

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

Artisan::command('comercial:create', function () {
    $name = trim((string) $this->ask('Nome do comercial'));
    $email = strtolower(trim((string) $this->ask('E-mail de acesso do comercial')));

    if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || User::where('email', $email)->exists()) {
        $this->error('Indique um nome e um e-mail válidos que ainda não estejam registados.');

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
        'role' => 'comercial',
        'status' => 'ativo',
    ]);

    $this->info('Conta comercial criada. Aceda a /login para entrar.');

    return 0;
})->purpose('Criar uma conta comercial com acesso apenas às mensagens comerciais');

Artisan::command('resend:sync-inbox {--all : Importar todo o histórico ainda disponível no Resend}', function (ResendInboundMessageImporter $importer) {
    $key = (string) config('services.resend.inbound_key');
    if ($key === '') {
        $this->error('RESEND_INBOUND_API_KEY não configurada.');

        return 1;
    }

    $query = ['limit' => 100];
    if (! $this->option('all')) {
        $query['start_date'] = now()->subDays(2)->toIso8601String();
    }

    $ids = [];
    do {
        $page = Http::withToken($key)->acceptJson()->timeout(20)
            ->get('https://api.resend.com/emails/receiving', $query)->throw()->json();
        $items = $page['data'] ?? [];
        foreach ($items as $item) {
            if (isset($item['id'])) {
                $ids[] = $item['id'];
            }
        }

        if (! ($page['has_more'] ?? false)) {
            break;
        }
        if ($items === [] || ! isset($items[array_key_last($items)]['id'])) {
            throw new RuntimeException('Paginação inválida devolvida pelo Resend.');
        }
        $query['after'] = $items[array_key_last($items)]['id'];
    } while (true);

    $imported = 0;
    $failed = 0;
    foreach (array_reverse(array_unique($ids)) as $id) {
        if (DB::table('resend_imports')->where('provider_email_id', $id)->exists()) {
            continue;
        }

        try {
            $importer->import(['type' => 'email.received', 'data' => ['email_id' => $id]]);
            $imported++;
        } catch (Throwable $exception) {
            $failed++;
            Log::error('Não foi possível reconciliar um e-mail recebido do Resend.', [
                'email_id' => $id,
                'exception' => $exception,
            ]);
        }
    }

    $this->info("{$imported} e-mail(s) recebido(s) importado(s) para o painel AMIS.");
    if ($failed > 0) {
        $this->error("{$failed} e-mail(s) falharam e serão novamente tentados na próxima sincronização.");
    }

    return $failed > 0 ? 1 : 0;
})->purpose('Reconciliar e-mails recebidos no Resend com o painel AMIS');

Schedule::command('resend:sync-inbox')->hourly();
