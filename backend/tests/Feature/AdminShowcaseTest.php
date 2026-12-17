<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminShowcaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_showcase(): void
    {
        $this->get('/admin/showcase')->assertRedirect('/admin/login');
        $this->put('/admin/showcase', ['showcase_url' => 'https://x.com'])->assertRedirect('/admin/login');
    }

    public function test_showcase_page_shows_current_values(): void
    {
        Profile::create(['name' => 'Me', 'showcase_url' => 'https://www.tiktok.com/@me']);

        $this->actingAs(User::factory()->create())
            ->get('/admin/showcase')->assertOk()->assertSee('https://www.tiktok.com/@me');
    }

    public function test_update_showcase_appears_in_api(): void
    {
        Profile::create(['name' => 'Me']);

        $this->actingAs(User::factory()->create())
            ->put('/admin/showcase', [
                'showcase_label' => 'My TikTok Showcase',
                'showcase_url' => 'https://www.tiktok.com/@me',
                'showcase_enabled' => '1',
            ])->assertRedirect('/admin/showcase');

        $this->getJson('/api/card')
            ->assertJsonPath('showcase.label', 'My TikTok Showcase')
            ->assertJsonPath('showcase.url', 'https://www.tiktok.com/@me');
    }

    public function test_disabled_showcase_is_null_in_api(): void
    {
        Profile::create(['name' => 'Me', 'showcase_url' => 'https://www.tiktok.com/@me', 'showcase_enabled' => false]);

        $this->getJson('/api/card')->assertJsonPath('showcase', null);
    }

    public function test_enabled_requires_valid_url(): void
    {
        Profile::create(['name' => 'Me']);

        $this->actingAs(User::factory()->create())
            ->put('/admin/showcase', ['showcase_url' => 'not a url', 'showcase_enabled' => '1'])
            ->assertSessionHasErrors('showcase_url');

        $this->actingAs(User::factory()->create())
            ->put('/admin/showcase', ['showcase_url' => '', 'showcase_enabled' => '1'])
            ->assertSessionHasErrors('showcase_url');
    }

    public function test_empty_label_uses_default(): void
    {
        Profile::create(['name' => 'Me', 'showcase_url' => 'https://www.tiktok.com/@me', 'showcase_enabled' => true]);

        $this->getJson('/api/card')->assertJsonPath('showcase.label', 'View My Showcase');
    }
}
