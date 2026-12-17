<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectShowcaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(PortfolioSeeder::class);
    }

    public function test_home_lists_projects_and_exposes_data_for_the_detail_sheet(): void
    {
        $first = Project::query()->orderBy('sort')->first();

        $this->get('/')
            ->assertOk()
            ->assertSee('class="pg"', false)
            ->assertSee('window.__PROJECTS__', false)
            ->assertSee('class="pv"', false)
            ->assertSee($first->title)
            ->assertSee($first->slug);
    }

    public function test_every_project_gets_a_unique_slug(): void
    {
        $a = Project::create(['title' => 'Loja Online', 'description' => 'a']);
        $b = Project::create(['title' => 'Loja Online', 'description' => 'b']);

        $this->assertSame('loja-online', $a->slug);
        $this->assertSame('loja-online-2', $b->slug);
    }

    public function test_showcase_has_safe_defaults_for_old_projects(): void
    {
        $p = Project::create(['title' => 'Antigo', 'description' => 'Só o básico', 'tags' => ['API']]);
        $s = $p->showcase(1);

        $this->assertSame('Só o básico', $s['tagline']);
        $this->assertSame('API', $s['category']);
        $this->assertSame(['API'], $s['stack']);
        $this->assertSame([], $s['gallery']);
        $this->assertMatchesRegularExpression('/^#[0-9a-f]{6}$/i', $s['accent']);
    }

    public function test_admin_saves_the_showcase_fields(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/projects', [
            'title' => 'App de Entregas',
            'tagline' => 'Rotas em tempo real',
            'category' => 'Web App',
            'year' => '2026',
            'client' => 'Rota Certa',
            'role' => 'Design e desenvolvimento',
            'description' => 'Resumo curto.',
            'body' => "Primeiro.\n\nSegundo.",
            'features' => "Rastreio ao vivo\nComprovante digital",
            'stack' => 'Laravel, Alpine',
            'tags' => 'Web, Mobile',
            'accent' => '#3d82ff',
            'sort' => 9,
        ])->assertRedirect(route('admin.projects.index'));

        $p = Project::where('slug', 'app-de-entregas')->firstOrFail();
        $this->assertSame(['Rastreio ao vivo', 'Comprovante digital'], $p->features);
        $this->assertSame(['Laravel', 'Alpine'], $p->stack);
        $this->assertSame('#3d82ff', $p->accent);

        $this->get('/')->assertSee('App de Entregas');
    }

    public function test_agents_get_the_project_page_link(): void
    {
        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/call', 'params' => ['name' => 'listar_projetos', 'arguments' => []]])
            ->assertOk()
            ->assertSee('#projeto-');
    }
}
