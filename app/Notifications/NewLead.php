<?php

namespace App\Notifications;

use App\Models\Lead;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLead extends Notification
{
    public function __construct(public Lead $lead) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Novo contato pelo site ('.$this->lead->source.')')
            ->line('Nome: '.($this->lead->name ?: '—'))
            ->line('E-mail: '.$this->lead->email)
            ->line('Projeto: '.implode(', ', $this->lead->project_types ?? []))
            ->line('Mensagem: '.($this->lead->message ?: '—'))
            ->action('Ver no painel', route('admin.leads.index'));
    }
}
