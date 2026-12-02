# AMIS — Plataforma Web

Aplicação Laravel do site institucional e painel administrativo da **AMIS (Angola Mining Innovation & Solutions)**.

A AMIS recebe necessidades específicas de empresas mineiras e apresenta propostas de consultoria em quatro áreas: **equipamentos e manutenção, esquemas de tratamento mineral, planeamento de novas minas e prospeção geológica**. O âmbito e o preço são definidos por proposta para cada trabalho; o site não apresenta preços fixos. O directório de fornecedores apoia os pedidos relacionados com equipamentos.

Para projetos de britagem e crivagem, o cliente pode descarregar o [questionário técnico preenchível](public/formularios/questionario-britagem-crivagem-amis.pdf) na página de serviços, guardar as respostas no PDF e enviá-las para `info@amis.ao` após o primeiro contacto. O ficheiro é gerado por `python scripts/generate_crushing_questionnaire.py` (requer `reportlab`). Os dados operacionais são preenchidos pelo cliente; não há valores técnicos assumidos por defeito.

---

## Cursos

> ⏳ **Brevemente.** O módulo de cursos/formação não está disponível nesta versão da plataforma — foi removido do código actual. Os cursos serão disponibilizados brevemente, numa fase posterior do produto.

---

## Módulos

| Módulo | Rota pública | Painel admin |
|---|---|---|
| Home | `/` | — |
| Serviços (Consultoria + categorias de Equipamento) | `/servicos` | `/admin/consultorias`, `/admin/equipamentos` |
| Fornecedores de Equipamentos | `/fornecedores` | `/admin/fornecedores` |
| Projectos (portfólio) | `/projectos` | `/admin/projectos` |
| Sobre / Equipa | `/sobre`, `/fundadores/{slug}` | `/admin/equipa` |
| Contacto | `/contacto` | `/admin/mensagens` |
| Estatísticas (home) | — | `/admin/estatisticas` |
| Testemunhos | — | `/admin/testemunhos` |
| Área de Cliente (autenticada) | `/cliente/dashboard` | — |

O fluxo **"Pedir Introdução"** em `/fornecedores` cria uma mensagem em `/admin/mensagens` já associada ao fornecedor pedido, para a equipa AMIS fazer a ponte.

Conteúdo é multi-idioma (**PT / EN / FR**) — os modelos guardam colunas `_en` / `_fr` e o utilizador troca de idioma em `/locale/{lang}`.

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
