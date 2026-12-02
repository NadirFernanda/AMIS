# AMIS — Plataforma Web

Aplicação Laravel do site institucional e painel administrativo da **AMIS (Angola Mining Innovation & Solutions)**.

A AMIS recebe necessidades específicas de empresas mineiras e apresenta propostas de consultoria em quatro áreas: **equipamentos e manutenção, esquemas de tratamento mineral, planeamento de novas minas e prospeção geológica**. O âmbito e o preço são definidos por proposta para cada trabalho; o site não apresenta preços fixos. Os pedidos relacionados com equipamentos são tratados pela equipa, sem divulgar fornecedores.

Para projetos de britagem e crivagem, o cliente pode preencher o questionário técnico online na página de serviços. O pedido é guardado como mensagem no painel administrativo, com os dados operacionais indicados pelo cliente. Não há valores técnicos assumidos por defeito.

---

## Cursos

> ⏳ **Brevemente.** O módulo de cursos/formação não está disponível nesta versão da plataforma — foi removido do código actual. Os cursos serão disponibilizados brevemente, numa fase posterior do produto.

---

## Módulos

| Módulo | Rota pública | Painel admin |
|---|---|---|
| Home | `/` | — |
| Serviços (Consultoria + categorias de Equipamento) | `/servicos` | `/admin/consultorias`, `/admin/equipamentos` |
| Fornecedores (pedido sem lista pública) | `/fornecedores` | `/admin/fornecedores` |
| Projectos (portfólio em preparação) | `/projectos` | `/admin/projectos` |
| Sobre / Equipa | `/sobre`, `/fundadores/{slug}` | `/admin/equipa` |
| Contacto | `/contacto` | `/admin/mensagens` |
| Estatísticas (home) | — | `/admin/estatisticas` |
| Testemunhos | — | `/admin/testemunhos` |
| Área de Cliente (autenticada) | `/cliente/dashboard` | — |

As páginas `/fornecedores` e `/projectos` estão disponíveis no site. A primeira explica o processo de intermediação e encaminha pedidos de equipamentos para o formulário de contacto, sem expor a identidade dos fornecedores. A segunda informa que ainda não há projectos concluídos para publicar; registos no painel não aparecem automaticamente no portfólio público.

Conteúdo é multi-idioma (**PT / EN / FR**) — os modelos guardam colunas `_en` / `_fr` e o utilizador troca de idioma em `/locale/{lang}`.

---

## E-mail com Resend

Os formulários de contacto e o questionário técnico guardam sempre os pedidos em `/admin/mensagens`. Quando `MAIL_NOTIFICATION_ADDRESS` está configurado, enviam também um aviso à equipa. Se o envio falhar, o pedido continua no painel e o erro fica no log do Laravel. O painel permite responder ao remetente por e-mail quando `MAIL_MAILER` está configurado como `smtp` ou `resend`; com o mailer `log`, o formulário de resposta fica indisponível.

Para usar Resend, verificar primeiro o domínio remetente na conta Resend e adicionar no DNS os registos indicados para envio. Para receber mensagens em `info@amis.ao`, criar uma Inbox no Resend e configurar a receção no DNS; confirmar os registos MX existentes antes de os alterar. O endereço mostrado no site só deve ser usado depois de confirmar que recebe mensagens.

No `.env` do servidor (não no repositório):

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.resend.com
MAIL_PORT=587
MAIL_USERNAME=resend
MAIL_PASSWORD=chave_api_resend
MAIL_FROM_ADDRESS=info@amis.ao
MAIL_FROM_NAME=AMIS
MAIL_NOTIFICATION_ADDRESS=info@amis.ao
```

Depois, executar `php artisan config:cache` e testar um pedido de contacto. A chave API deve ficar apenas no `.env` do servidor. O Resend oferece envio SMTP sem dependências PHP adicionais; a conta gratuita tem limites de volume, que devem ser confirmados no [preçário atual](https://resend.com/pricing).

---

## Acesso ao painel administrativo

Depois de publicar o código e executar as migrações no servidor, criar a conta do cofundador com:

```bash
cd /var/www/AMIS/platform
php artisan admin:create
```

O comando pede nome, e-mail e palavra-passe de forma interativa; a palavra-passe fica oculta no terminal. Não é necessário colocar credenciais no repositório ou na linha de comandos. Depois, entrar em `/login` e abrir `/admin/mensagens` para ver os pedidos de contacto e os questionários técnicos. Só contas com o papel `admin` têm acesso a essa página.

---

## Stack

- Laravel 12 · PHP 8.2+
- Blade + Tailwind CSS 4 + Alpine.js
- SQLite em desenvolvimento (`database/database.sqlite`)
- Vite

---

## Desenvolvimento local

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate
php artisan db:seed --class=AboutContentSeeder  # fundadores iniciais

npm run dev        # noutro terminal
php artisan serve
```

---

## Deploy (actualizar servidor de produção)

```bash
cd /var/www/AMIS
git pull origin main

cd platform
php artisan migrate --force
php artisan db:seed --class=AboutContentSeeder --force

php artisan view:clear
php artisan route:clear
php artisan config:clear
php artisan cache:clear

php artisan config:cache
php artisan route:cache
```

Se o `git pull` recusar por "dubious ownership" (a correr como root):

```bash
git config --global --add safe.directory /var/www/AMIS
```
