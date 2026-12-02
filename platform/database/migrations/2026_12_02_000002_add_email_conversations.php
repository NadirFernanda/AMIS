<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mensagens', function (Blueprint $table) {
            $table->string('email', 254)->change();
            $table->string('source', 20)->default('form');
            $table->string('email_subject')->nullable();
            $table->string('received_to_email')->nullable();
            $table->string('provider_email_id')->nullable()->unique();
            $table->string('provider_thread_id')->nullable()->index();
            $table->string('internet_message_id')->nullable()->index();
            $table->timestamp('last_activity_at')->nullable()->index();
        });

        Schema::create('mensagem_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mensagem_id')->constrained('mensagens')->cascadeOnDelete();
            $table->string('direction', 20);
            $table->string('status', 20)->default('received');
            $table->string('from_email');
            $table->text('to_email');
            $table->text('subject');
            $table->longText('body');
            $table->longText('html_body')->nullable();
            $table->string('internet_message_id')->nullable()->index();
            $table->string('provider_email_id')->nullable()->unique();
            $table->string('provider_thread_id')->nullable()->index();
            $table->json('attachments')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();
        });

        Schema::create('resend_imports', function (Blueprint $table) {
            $table->string('provider_email_id')->primary();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resend_imports');
        Schema::dropIfExists('mensagem_emails');
        Schema::table('mensagens', function (Blueprint $table) {
            $table->string('email', 100)->change();
            $table->dropColumn(['source', 'email_subject', 'received_to_email', 'provider_email_id', 'provider_thread_id', 'internet_message_id', 'last_activity_at']);
        });
    }
};
