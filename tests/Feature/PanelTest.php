<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_panel_requires_authentication(): void
    {
        $this->get('/panel')->assertRedirect('/login');
    }

    public function test_panel_shows_the_authenticated_user_name(): void
    {
        $user = User::factory()->create(['name' => 'Ana Prueba']);

        $this->actingAs($user)
            ->get('/panel')
            ->assertOk()
            ->assertSeeText('Ana Prueba');
    }

    public function test_footer_shows_the_configured_server_name(): void
    {
        config()->set('app.server_name', 'Pg1');

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/panel')
            ->assertOk()
            ->assertSeeText('Pg1');
    }

    public function test_footer_falls_back_to_the_hostname(): void
    {
        config()->set('app.server_name', null);

        $this->get('/login')
            ->assertOk()
            ->assertSeeText((string) gethostname());
    }
}
