<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
