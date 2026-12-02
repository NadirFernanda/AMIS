<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MensagemEmail extends Model
{
    protected $table = 'mensagem_emails';

    protected $fillable = [
        'direction', 'status', 'from_email', 'to_email', 'subject', 'body', 'html_body',
        'internet_message_id', 'provider_email_id', 'provider_thread_id',
        'attachments', 'read_at', 'occurred_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'read_at' => 'datetime',
        'occurred_at' => 'datetime',
    ];

    public function mensagem()
    {
        return $this->belongsTo(Mensagem::class);
    }
}
