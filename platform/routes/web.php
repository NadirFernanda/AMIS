<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ClientesAdminController;
use App\Http\Controllers\Admin\ConsultoriasAdminController;
use App\Http\Controllers\Admin\EquipaAdminController;
use App\Http\Controllers\Admin\EquipamentosAdminController;
use App\Http\Controllers\Admin\EstatisticasAdminController;
use App\Http\Controllers\Admin\FornecedoresAdminController;
use App\Http\Controllers\Admin\MensagensAdminController;
use App\Http\Controllers\Admin\ProjectosAdminController;
use App\Http\Controllers\Admin\TestemunhosAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CrushingQuestionnaireController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ResendWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::post('/webhooks/resend', ResendWebhookController::class)->name('webhooks.resend');
Route::get('/servicos', [PublicController::class, 'services'])->name('services');
Route::get('/formacoes', [PublicController::class, 'training'])->name('training');
Route::get('/questionario-britagem-crivagem', [CrushingQuestionnaireController::class, 'create'])->name('questionnaire.crushing');
Route::post('/questionario-britagem-crivagem', [CrushingQuestionnaireController::class, 'store'])
    ->name('questionnaire.crushing.store')->middleware('throttle:3,1');
Route::get('/fornecedores', [PublicController::class, 'suppliers'])->name('fornecedores');
Route::get('/sobre', [PublicController::class, 'about'])->name('about');
Route::get('/projectos', [PublicController::class, 'projects'])->name('projects');
Route::get('/contacto', [PublicController::class, 'contact'])->name('contact');
Route::post('/contacto', [PublicController::class, 'sendContact'])->name('contact.send')->middleware('throttle:3,1');
Route::get('/fundadores/{slug}', [PublicController::class, 'fundador'])->name('fundador');

// Troca de idioma
Route::get('/locale/{lang}', function (string $lang) {
    $supported = ['pt', 'en', 'fr'];
    if (in_array($lang, $supported)) {
        session(['locale' => $lang]);
    }
    // Prevent open redirect: only go back if Referer is same host
    $previous = url()->previous();
    $appHost = parse_url(config('app.url'), PHP_URL_HOST) ?? request()->getHost();
    $prevHost = parse_url($previous, PHP_URL_HOST);
    if ($prevHost && $prevHost !== $appHost && $prevHost !== request()->getHost()) {
        return redirect()->route('home');
    }

    return redirect($previous ?: route('home'));
})->name('locale.switch');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt')->middleware(['guest', 'throttle:5,1']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Área Cliente (protegida)
Route::middleware('auth')->prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/dashboard', [ClienteController::class, 'dashboard'])->name('dashboard');
    Route::post('/testemunho', [ClienteController::class, 'storeTestemunho'])->name('testemunho.store');
});

// Painel Admin (protegido: auth + admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::resource('clientes', ClientesAdminController::class)
        ->parameters(['clientes' => 'cliente']);
    Route::patch('/clientes/{cliente}/toggle', [ClientesAdminController::class, 'toggleStatus'])
        ->name('clientes.toggle');

    Route::resource('consultorias', ConsultoriasAdminController::class)
        ->except(['show'])
        ->parameters(['consultorias' => 'consultoria']);
    Route::patch('/consultorias/{consultoria}/toggle', [ConsultoriasAdminController::class, 'toggleAtivo'])
        ->name('consultorias.toggle');

    // Mensagens de contacto
    Route::get('/mensagens', [MensagensAdminController::class, 'index'])->name('mensagens.index');
    Route::get('/mensagens/{mensagem}', [MensagensAdminController::class, 'show'])->name('mensagens.show');
    Route::post('/mensagens/{mensagem}/responder', [MensagensAdminController::class, 'responder'])->name('mensagens.responder')->middleware('throttle:5,1');
    Route::get('/mensagens/{mensagem}/emails/{email}/anexos/{attachmentId}', [MensagensAdminController::class, 'downloadAttachment'])->name('mensagens.anexos');
    Route::patch('/mensagens/{mensagem}/lida', [MensagensAdminController::class, 'marcarLida'])->name('mensagens.toggle');
    Route::delete('/mensagens/{mensagem}', [MensagensAdminController::class, 'destroy'])->name('mensagens.destroy');

    // Equipa
    Route::resource('equipa', EquipaAdminController::class)
        ->except(['show'])
        ->parameters(['equipa' => 'membro']);
    Route::patch('/equipa/{membro}/toggle', [EquipaAdminController::class, 'toggleAtivo'])
        ->name('equipa.toggle');

    // Equipamentos
    Route::resource('equipamentos', EquipamentosAdminController::class)
        ->except(['show'])
        ->parameters(['equipamentos' => 'equipamento']);
    Route::patch('/equipamentos/{equipamento}/toggle', [EquipamentosAdminController::class, 'toggleAtivo'])
        ->name('equipamentos.toggle');

    // Fornecedores
    Route::resource('fornecedores', FornecedoresAdminController::class)
        ->except(['show'])
        ->parameters(['fornecedores' => 'fornecedor']);
    Route::patch('/fornecedores/{fornecedor}/toggle', [FornecedoresAdminController::class, 'toggleAtivo'])
        ->name('fornecedores.toggle');

    // Estatísticas
    Route::get('/estatisticas', [EstatisticasAdminController::class, 'index'])->name('estatisticas.index');
    Route::put('/estatisticas', [EstatisticasAdminController::class, 'update'])->name('estatisticas.update');

    // Projectos
    Route::resource('projectos', ProjectosAdminController::class)
        ->except(['show'])
        ->parameters(['projectos' => 'projecto']);
    Route::patch('/projectos/{projecto}/toggle', [ProjectosAdminController::class, 'toggleAtivo'])
        ->name('projectos.toggle');

    // Testemunhos
    Route::resource('testemunhos', TestemunhosAdminController::class)
        ->except(['show'])
        ->parameters(['testemunhos' => 'testemunho']);
    Route::patch('/testemunhos/{testemunho}/toggle', [TestemunhosAdminController::class, 'toggleAtivo'])
        ->name('testemunhos.toggle');
});

// Caixa comercial: o comercial não recebe permissões administrativas.
Route::middleware(['auth', 'comercial'])->prefix('comercial')->name('comercial.')->group(function () {
    Route::get('/mensagens', [MensagensAdminController::class, 'index'])->name('mensagens.index');
    Route::get('/mensagens/{mensagem}', [MensagensAdminController::class, 'show'])->name('mensagens.show');
    Route::post('/mensagens/{mensagem}/responder', [MensagensAdminController::class, 'responder'])->name('mensagens.responder')->middleware('throttle:5,1');
    Route::get('/mensagens/{mensagem}/emails/{email}/anexos/{attachmentId}', [MensagensAdminController::class, 'downloadAttachment'])->name('mensagens.anexos');
    Route::patch('/mensagens/{mensagem}/lida', [MensagensAdminController::class, 'marcarLida'])->name('mensagens.toggle');
    Route::delete('/mensagens/{mensagem}', [MensagensAdminController::class, 'destroy'])->name('mensagens.destroy');
});
