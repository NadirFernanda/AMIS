# AMIS — Plataforma Web

Aplicação Laravel do site institucional e painel administrativo da **AMIS (Angola Mining Innovation & Solutions)**.

A AMIS recebe necessidades específicas de empresas mineiras e apresenta propostas de consultoria em quatro áreas: **equipamentos e manutenção, esquemas de tratamento mineral, planeamento de novas minas e prospeção geológica**. O âmbito e o preço são definidos por proposta para cada trabalho; o site não apresenta preços fixos. Os pedidos relacionados com equipamentos são tratados pela equipa, sem divulgar fornecedores.

Para projetos de britagem e crivagem, o cliente pode preencher o questionário técnico online na página de serviços. O pedido é guardado como mensagem no painel administrativo, com os dados operacionais indicados pelo cliente. Não há valores técnicos assumidos por defeito.

---

## Formações

A página pública `/formacoes` apresenta 64 cursos do catálogo institucional AMIS e seis propostas de tecnologia alinhadas com o perfil da cofundadora Fernanda. Os temas estão organizados por cinco áreas, com resumos, modalidades possíveis e programas práticos. O interessado pode pedir informações sobre um curso; o formulário de contacto abre com o assunto e o curso preenchidos, e o pedido fica em `/admin/mensagens`. Os programas, datas e condições de realização são definidos mediante proposta; esta página não anuncia turmas nem inscrições confirmadas.

---

## Módulos

| Módulo | Rota pública | Painel admin |
|---|---|---|
| Home | `/` | — |
| Serviços (Consultoria + categorias de Equipamento) | `/servicos` | `/admin/consultorias`, `/admin/equipamentos` |
| Formações (catálogo e pedidos de informação) | `/formacoes` | `/admin/mensagens` |
| Fornecedores (pedido sem lista pública) | `/fornecedores` | `/admin/fornecedores` |
| Projectos (portfólio em preparação) | `/projectos` | `/admin/projectos` |
| Sobre / Equipa | `/sobre`, `/fundadores/{slug}` | `/admin/equipa` |
| Contacto | `/contacto` | `/admin/mensagens` |
| Mensagens comerciais | — | `/comercial/mensagens` (comercial e admin) |
| Estatísticas (home) | — | `/admin/estatisticas` |
| Testemunhos | — | `/admin/testemunhos` |
| Área de Cliente (autenticada) | `/cliente/dashboard` | — |

As páginas `/fornecedores` e `/projectos` estão disponíveis no site. A primeira explica o processo de intermediação e encaminha pedidos de equipamentos para o formulário de contacto, sem expor a identidade dos fornecedores. A segunda informa que ainda não há projectos concluídos para publicar; registos no painel não aparecem automaticamente no portfólio público.

Conteúdo é multi-idioma (**PT / EN / FR**) — os modelos guardam colunas `_en` / `_fr` e o utilizador troca de idioma em `/locale/{lang}`.
Na página de formações, os textos de navegação e apresentação estão traduzidos; os nomes e resumos dos cursos seguem o catálogo original em português.

---

## E-mail com Resend

Os formulários de contacto e o questionário técnico guardam sempre os pedidos em `/admin/mensagens`. Quando `MAIL_NOTIFICATION_ADDRESS` está configurado, enviam também um aviso à equipa. Se o envio falhar, o pedido continua no painel e o erro fica no log do Laravel. O painel permite responder ao remetente por e-mail quando `MAIL_MAILER` está configurado como `smtp` ou `resend`; com o mailer `log`, o formulário de resposta fica indisponível. Cada resposta enviada fica guardada no histórico com o remetente e o destinatário.

Para usar Resend, verificar primeiro o domínio remetente na conta Resend e adicionar no DNS os registos indicados para envio. Para receber mensagens em `geral@amis.ao`, ativar **Enable receiving** no domínio, copiar o MX indicado pelo Resend para a Cloudflare e criar uma Inbox `geral@amis.ao`. Confirmar os MX existentes antes de os alterar. O endereço mostrado no site só deve ser usado depois de confirmar que recebe mensagens. O [Resend separa verificação de envio e receção](https://resend.com/docs/dashboard/receiving/custom-domains).

No `.env` do servidor (não no repositório):

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.resend.com
MAIL_PORT=587
MAIL_USERNAME=resend
MAIL_PASSWORD=chave_api_resend
MAIL_FROM_ADDRESS=geral@amis.ao
MAIL_FROM_NAME=AMIS
MAIL_NOTIFICATION_ADDRESS=
RESEND_INBOUND_API_KEY=chave_separada_com_full_access
RESEND_WEBHOOK_SECRET=whsec_segredo_do_webhook
RESEND_INBOUND_DOMAIN=amis.ao
```

`MAIL_PASSWORD` é a chave **Sending access** usada para SMTP. A leitura do conteúdo recebido pela API requer uma **outra chave Full access** em `RESEND_INBOUND_API_KEY`; a chave de envio não lê mensagens. Criar em **Resend → Webhooks** um endpoint `https://amis.ao/webhooks/resend` com os eventos `inbox.email.received` e `email.received`. Copiar o *signing secret* `whsec_...` desse webhook para `RESEND_WEBHOOK_SECRET`. O AMIS verifica a assinatura antes de ler o evento, importa o corpo pela API e associa a resposta à conversa pelo identificador da mensagem ou pelo código `[AMIS #ID]` do assunto. Se não houver correspondência, cria uma conversa nova. [Eventos de Inbox](https://resend.com/docs/webhooks/inboxes/email-received), [verificação de webhooks](https://resend.com/docs/webhooks/verify-webhooks-requests), [permissões das chaves](https://resend.com/changelog/new-api-key-permissions).

Depois de publicar o código, executar `php artisan migrate --force`, `php artisan optimize:clear`, `php artisan config:cache`, `php artisan route:cache` e `php artisan view:cache`. O comando `php artisan resend:sync-inbox --all` importa o histórico recebido que ainda esteja disponível no Resend. O comando `php artisan resend:sync-inbox` reconcilia os últimos dois dias e está agendado a cada hora; configurar o [Laravel Scheduler](https://laravel.com/docs/13.x/scheduling#running-the-scheduler) no servidor para o executar. A sincronização é idempotente, para que os eventos repetidos não dupliquem mensagens. As chaves e o segredo devem ficar apenas no `.env` do servidor. A conta gratuita tem limites de volume, que devem ser confirmados no [preçário atual](https://resend.com/pricing).

---

## Acesso ao painel administrativo

A caixa comercial fica em `/comercial/mensagens`. E-mails recebidos em `MAIL_COMMERCIAL_ADDRESS` (por defeito `comercial@amis.ao`) entram nessa caixa; os restantes pedidos continuam na caixa geral. A conta com papel `comercial` só pode consultar, marcar como lidas, responder e eliminar conversas comerciais. O administrador também pode abrir essa caixa pelo menu, mantendo acesso separado à caixa geral e ao restante painel. Respostas comerciais saem pelo endereço configurado em `MAIL_COMMERCIAL_ADDRESS`.

Antes de usar a caixa em produção, criar a Inbox `comercial@amis.ao` no Resend para o mesmo domínio e confirmar o recebimento. Definir `MAIL_COMMERCIAL_ADDRESS` no `.env` do servidor se o endereço for diferente. O webhook e a chave de leitura já usados pela caixa geral servem para importar as duas caixas; verificar que a chave tem acesso à nova Inbox. Criar a conta do comercial no servidor com `php artisan comercial:create`, que pede nome, e-mail de acesso e palavra-passe de forma interativa. Depois de publicar, executar a migração e limpar o cache de configuração e rotas. A conta não é criada automaticamente pelo deploy.

Os formulários públicos de contacto continuam a alimentar a caixa geral. Para encaminhar um pedido diretamente ao comercial, o cliente deve enviar para o endereço comercial depois de a Inbox estar ativa.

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
