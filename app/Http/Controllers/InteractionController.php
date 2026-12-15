<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Post;
use App\Models\Profile;
use App\Models\ProfileVisit;
use App\Notifications\NewLead;
use App\Services\WeatherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class InteractionController extends Controller
{
    public function follow(Request $request): JsonResponse
    {
        $profile = Profile::current();
        $following = ! $request->session()->get('following', false);

        $following ? $profile->increment('followers') : $profile->decrement('followers');
        $request->session()->put('following', $following);

        return response()->json(['following' => $following, 'followers' => $profile->fresh()->followers]);
    }

    public function like(Request $request, Post $post): JsonResponse
    {
        abort_unless($post->published, 404);

        $liked = $request->session()->get('liked_posts', []);
        $isLiked = in_array($post->id, $liked, true);

        if ($request->boolean('only_like') && $isLiked) {
            return response()->json(['liked' => true, 'likes' => $post->likes]);
        }

        if ($isLiked) {
            $post->decrement('likes');
            $liked = array_values(array_diff($liked, [$post->id]));
        } else {
            $post->increment('likes');
            $liked[] = $post->id;
        }
        $request->session()->put('liked_posts', $liked);

        return response()->json(['liked' => ! $isLiked, 'likes' => $post->fresh()->likes]);
    }

    public function comments(Post $post): JsonResponse
    {
        abort_unless($post->published, 404);

        return response()->json(
            $post->comments()->limit(50)->get(['id', 'author', 'body', 'created_at'])
                ->map(fn ($c) => ['id' => $c->id, 'author' => $c->author, 'body' => $c->body, 'when' => $c->created_at->diffForHumans()])
        );
    }

    public function comment(Request $request, Post $post): JsonResponse
    {
        abort_unless($post->published, 404);

        $data = $request->validate([
            'author' => ['nullable', 'string', 'max:40'],
            'body' => ['required', 'string', 'max:500'],
        ], ['body.required' => 'Escreva um comentário.', 'body.max' => 'Comentário muito longo (máx. 500 caracteres).']);

        $comment = $post->allComments()->create([
            'author' => ($data['author'] ?? null) ?: 'visitante',
            'body' => $data['body'],
        ]);

        return response()->json(['id' => $comment->id, 'author' => $comment->author, 'body' => $comment->body, 'when' => 'agora'], 201);
    }

    public function lead(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'project_types' => ['nullable', 'array', 'max:6'],
            'project_types.*' => ['string', 'max:40'],
            'message' => ['nullable', 'string', 'max:3000'],
            'source' => ['nullable', 'in:form,dm'],
            'website' => ['prohibited'], // honeypot
        ], [
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Esse e-mail parece incompleto. Pode conferir?',
            'website.prohibited' => 'Não foi possível enviar.',
        ]);

        $lead = Lead::create($data + ['source' => $data['source'] ?? 'form']);

        $to = Profile::current()->contact_email;
        if ($to) {
            try {
                Notification::route('mail', $to)->notify(new NewLead($lead));
            } catch (\Throwable $e) {
                Log::warning('Falha ao notificar lead: '.$e->getMessage());
            }
        }

        return response()->json(['ok' => true], 201);
    }

    /**
     * Clima para a cena. Sem coordenadas, usa a cidade do estúdio (configurada no painel).
     * Com lat/lon (o visitante clicou em "usar minha localização"), usa o clima dele.
     */
    public function ambient(Request $request, WeatherService $weather): JsonResponse
    {
        $data = $request->validate([
            'lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:lon'],
            'lon' => ['nullable', 'numeric', 'between:-180,180', 'required_with:lat'],
        ]);

        $profile = Profile::current();
        $visitor = isset($data['lat'], $data['lon']);
        $lat = $visitor ? (float) $data['lat'] : (float) ($profile->weather_lat ?? -23.5505);
        $lon = $visitor ? (float) $data['lon'] : (float) ($profile->weather_lon ?? -46.6333);

        return response()->json([
            'city' => $visitor ? null : $profile->weather_city,
            'source' => $visitor ? 'visitor' : 'studio',
            'weather' => $weather->current($lat, $lon),
        ]);
    }

    public function views(): JsonResponse
    {
        return response()->json(ProfileVisit::lastDays(30));
    }
}
