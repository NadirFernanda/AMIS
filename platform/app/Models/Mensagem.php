<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensagem extends Model
{
    protected $table = 'mensagens';

    protected $fillable = ['name', 'email', 'empresa', 'subject', 'message', 'lida', 'fornecedor_id', 'source', 'email_subject', 'received_to_email', 'provider_email_id', 'provider_thread_id', 'internet_message_id', 'last_activity_at', 'mailbox'];

    protected $casts = ['lida' => 'boolean', 'last_activity_at' => 'datetime'];

    public function getSubjectLabelAttribute(): string
    {
        if ($this->source === 'email' && $this->email_subject) {
            return $this->email_subject;
        }

        return match ($this->subject) {
            'consultoria' => 'Consultoria mineira',
            'equipamentos' => 'Equipamentos e manutenção',
            'tratamento' => 'Tratamento mineral',
            'planeamento' => 'Planeamento de minas',
            'prospeccao' => 'Prospeção geológica',
            'britagem_crivagem' => 'Questionário: britagem e crivagem',
            'formacao' => 'Formação profissional',
            'parceria' => 'Parceria',
            default => 'Outro assunto',
        };
    }

    public function fornecedor()
    {
        return $this->belongsTo(Fornecedor::class);
    }

    public function emails()
    {
        return $this->hasMany(MensagemEmail::class);
    }

    public function scopeNaoLidas($query)
    {
        return $query->where(function ($query) {
            $query->where('lida', false)
                ->orWhereHas('emails', fn ($emails) => $emails->where('direction', 'inbound')->whereNull('read_at'));
        });
    }

    public function scopeMailbox($query, string $mailbox)
    {
        return $query->where('mailbox', $mailbox);
    }
}
