<?php

namespace App\Models;

use App\Models\Profile;
use App\Notifications\NewLead;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class Lead extends Model
{
    protected $fillable = ['name', 'email', 'project_types', 'message', 'source', 'read_at'];

    protected function casts(): array
    {
        return ['project_types' => 'array', 'read_at' => 'datetime'];
    }

    public function sourceLabel(): string
    {
        return match ($this->source) {
            'dm' => 'Chat (DM)',
            'agent' => 'Agente de IA',
            default => 'Formulário',
        };
    }

    /** Cria o lead e avisa o dono por e-mail (se configurado). Falha de e-mail nunca derruba o pedido. */
    public static function capture(array $data, string $source): self
    {
        $lead = static::create($data + ['source' => $source]);

        if ($to = Profile::current()->contact_email) {
            try {
                Notification::route('mail', $to)->notify(new NewLead($lead));
            } catch (\Throwable $e) {
                Log::warning('Falha ao notificar lead: '.$e->getMessage());
            }
        }

        return $lead;
    }
}
