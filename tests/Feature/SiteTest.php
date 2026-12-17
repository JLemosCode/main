<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\WeatherService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(PortfolioSeeder::class);
    }

    public function test_home_renders_scene_panel_and_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="stage"', false)
            ->assertSee('J. Lemos')
            ->assertSee('Web Apps em Laravel')
            ->assertSee('Ideias que viraram produto');
    }

    public function test_follow_toggles_and_updates_counter(): void
    {
        $start = Profile::current()->followers;

        $this->postJson('/follow')->assertOk()->assertJson(['following' => true, 'followers' => $start + 1]);
        $this->postJson('/follow')->assertOk()->assertJson(['following' => false, 'followers' => $start]);
    }

    public function test_like_toggles_once_per_session(): void
    {
        $post = Post::first();
        $likes = $post->likes;

        $this->postJson("/posts/{$post->id}/like")->assertJson(['liked' => true, 'likes' => $likes + 1]);
        $this->postJson("/posts/{$post->id}/like", ['only_like' => true])->assertJson(['liked' => true, 'likes' => $likes + 1]);
        $this->postJson("/posts/{$post->id}/like")->assertJson(['liked' => false, 'likes' => $likes]);
    }

    public function test_visitor_can_comment(): void
    {
        $post = Post::first();

        $this->postJson("/posts/{$post->id}/comments", ['body' => 'Quero um sistema assim!'])->assertCreated();
        $this->getJson("/posts/{$post->id}/comments")->assertOk()->assertJsonFragment(['body' => 'Quero um sistema assim!', 'author' => 'visitante']);
    }

    public function test_contact_form_and_dm_create_leads(): void
    {
        $this->postJson('/leads', ['name' => 'Ana', 'email' => 'ana@exemplo.com', 'project_types' => ['SaaS'], 'message' => 'Oi'])->assertCreated();
        $this->postJson('/leads', ['email' => 'bia@exemplo.com', 'source' => 'dm', 'project_types' => ['Web App']])->assertCreated();
        $this->postJson('/leads', ['email' => 'invalido'])->assertUnprocessable();
        $this->postJson('/leads', ['email' => 'bot@exemplo.com', 'website' => 'spam'])->assertUnprocessable();

        $this->assertSame(2, Lead::count());
        $this->assertSame('dm', Lead::where('email', 'bia@exemplo.com')->value('source'));
    }

    public function test_views_endpoint_returns_30_days(): void
    {
        $this->get('/');
        $days = $this->getJson('/stats/views')->assertOk()->json();

        $this->assertCount(30, $days);
        $this->assertSame(1, end($days)['count']);
    }

    public function test_admin_pages_require_login_and_render(): void
    {
        $this->get('/admin/posts')->assertRedirect('/login');

        $user = User::factory()->create();
        foreach (['/dashboard', '/admin/posts', '/admin/posts/create', '/admin/projects', '/admin/services', '/admin/highlights', '/admin/leads', '/admin/perfil'] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }
    }

    public function test_admin_can_update_profile_and_highlight_slides(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put('/admin/perfil', [
            'handle' => 'lemos.dev', 'name' => 'Lemos', 'followers' => 200, 'following' => 10, 'dm_keyword' => 'BUILD',
        ])->assertRedirect();
        $this->assertSame('lemos.dev', Profile::current()->handle);

        $h = \App\Models\Highlight::where('slug', 'dicas')->first();
        $this->actingAs($user)->put("/admin/highlights/{$h->id}", [
            'name' => 'Dicas', 'slug' => 'dicas', 'color' => '#eab308', 'visible' => '1',
            'slides' => "Primeira | Texto 1\nSegunda | Texto 2",
        ])->assertRedirect('/admin/highlights');
        $this->assertSame(['Primeira', 'Segunda'], $h->slides()->pluck('title')->all());
    }

    public function test_registration_closes_after_first_user(): void
    {
        $this->get('/register')->assertOk();
        User::factory()->create();
        $this->get('/register')->assertNotFound();
    }

    public function test_weather_codes_map_to_scene_conditions(): void
    {
        $this->assertSame('clear', WeatherService::condition(0));
        $this->assertSame('clouds', WeatherService::condition(3));
        $this->assertSame('rain', WeatherService::condition(63));
        $this->assertSame('rain', WeatherService::condition(81));
        $this->assertSame('storm', WeatherService::condition(95));
    }

    public function test_ambient_returns_studio_weather_and_accepts_visitor_location(): void
    {
        Http::fake(['*open-meteo.com/*' => Http::response([
            'utc_offset_seconds' => -10800,
            'current' => ['temperature_2m' => 21.4, 'weather_code' => 61, 'is_day' => 0],
            'daily' => ['sunrise' => ['2026-12-15T05:15'], 'sunset' => ['2026-12-15T18:50']],
        ])]);

        $this->getJson('/ambiente')->assertOk()
            ->assertJson(['city' => 'São Paulo', 'source' => 'studio', 'weather' => ['condition' => 'rain', 'temperature' => 21.4]]);

        $this->getJson('/ambiente?lat=-22.9&lon=-43.2')->assertOk()->assertJson(['source' => 'visitor', 'city' => null]);
        $this->getJson('/ambiente?lat=200&lon=0')->assertUnprocessable();
    }

    public function test_ambient_survives_weather_api_failure(): void
    {
        Http::fake(['*' => Http::response('erro', 500)]);
        $this->getJson('/ambiente')->assertOk()->assertJson(['weather' => null]);
    }

    // ---------- agentes de IA ----------

    public function test_home_has_json_ld_and_agent_headers(): void
    {
        $res = $this->get('/');
        $res->assertOk();
        $res->assertHeader('Content-Signal', config('site.content_signal'));
        $this->assertStringContainsString('rel="describedby"', $res->headers->get('Link'));
        $this->assertStringContainsString('rel="mcp-server-card"', $res->headers->get('Link'));

        $html = $res->getContent();
        $this->assertMatchesRegularExpression('#<script type="application/ld\+json">(.+?)</script>#s', $html);
        preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $html, $m);
        $ld = json_decode($m[1], true);
        $types = collect($ld['@graph'])->pluck('@type')->flatten()->all();
        $this->assertContains('ProfessionalService', $types);
        $this->assertContains('WebSite', $types);
        $this->assertContains('ItemList', $types);
        $this->assertStringContainsString('/sobre', $html);
        $this->assertStringContainsString('/termos', $html);
        $this->assertStringContainsString('/privacidade', $html);
    }

    public function test_institutional_pages_render(): void
    {
        foreach (['/sobre', '/contato', '/termos', '/privacidade'] as $path) {
            $this->get($path)->assertOk()->assertSee('application/ld+json', false);
        }
    }

    public function test_llms_txt_and_markdown(): void
    {
        $this->get('/llms.txt')->assertOk()->assertSee('J. Lemos')->assertSee('/mcp');
        $this->get('/index.md')->assertOk()->assertHeader('Content-Type', 'text/markdown; charset=utf-8')->assertSee('## Contato');

        $res = $this->get('/', ['Accept' => 'text/markdown']);
        $res->assertOk();
        $this->assertStringStartsWith('text/markdown', $res->headers->get('Content-Type'));
        $this->assertStringContainsString('# J. Lemos', $res->getContent());

        // Navegadores continuam recebendo HTML.
        $this->get('/', ['Accept' => 'text/html,application/xhtml+xml,*/*;q=0.8'])
            ->assertOk()->assertSee('<!DOCTYPE html>', false);
    }

    public function test_mcp_server_card_and_tools(): void
    {
        $card = $this->getJson('/.well-known/mcp/server-card.json')->assertOk()->json();
        $this->assertSame(url('/mcp'), $card['transport']['endpoint']);
        $this->assertArrayHasKey('serverInfo', $card);

        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'initialize'])
            ->assertOk()->assertJsonPath('result.serverInfo.name', 'jlemos-portfolio');

        $names = collect($this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 2, 'method' => 'tools/list'])->json('result.tools'))->pluck('name');
        $this->assertTrue($names->contains('listar_servicos'));

        $res = $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 3, 'method' => 'tools/call',
            'params' => ['name' => 'listar_servicos', 'arguments' => ['categoria' => 'dev']]])->assertOk();
        $this->assertStringContainsString('"servicos"', $res->json('result.content.0.text'));

        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'method' => 'notifications/initialized'])->assertStatus(202);
        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 4, 'method' => 'nope'])->assertJsonPath('error.code', -32601);
    }

    public function test_mcp_contact_tool_creates_lead(): void
    {
        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/call',
            'params' => ['name' => 'enviar_pedido_de_contato', 'arguments' => ['email' => 'agente@example.com', 'mensagem' => 'Preciso de um site']]])
            ->assertOk()->assertJsonPath('result.isError', false);
        $this->assertDatabaseHas('leads', ['email' => 'agente@example.com', 'source' => 'agent']);

        $bad = $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 2, 'method' => 'tools/call',
            'params' => ['name' => 'enviar_pedido_de_contato', 'arguments' => ['email' => 'invalido']]]);
        $bad->assertJsonPath('result.isError', true);
    }

    public function test_sitemap_robots_h1_and_email(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee('<urlset', false)->assertSee('/sobre', false);
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.url('/sitemap.xml'))->assertSee('Content-Signal');

        Profile::current()->update(['contact_email' => 'oi@jlemos.digital']);
        $html = $this->get('/')->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('mailto:oi@jlemos.digital', $html);
        $this->assertStringContainsString('"email":"oi@jlemos.digital"', $html);
        $this->assertStringContainsString('<meta name="description"', $html);
        $this->assertStringContainsString('rel="canonical"', $html);
    }

    public function test_admin_dashboard_has_themed_shell_and_agent_leads(): void
    {
        Lead::capture(['email' => 'agente@example.com', 'message' => 'Quero um site'], 'agent');
        $user = User::factory()->create(['name' => 'Jonas Lemos']);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('adm-side', false)
            ->assertSee('adm-tabs', false)
            ->assertSee('Agente de IA')
            ->assertSee('Jonas');
        $this->actingAs($user)->get('/admin/leads')->assertOk()->assertSee('Agente de IA');

        $this->get('/login')->assertOk()->assertSee('adm-gcard', false);
    }
}
