<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\SocialLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CardApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_card_returns_profile_and_ordered_links(): void
    {
        Profile::create(['name' => 'Jane Doe', 'title' => 'Dev', 'email' => 'jane@example.com']);
        SocialLink::create(['name' => 'GitHub', 'icon' => 'github', 'url' => 'https://github.com/jane', 'sort_order' => 2]);
        SocialLink::create(['name' => 'Facebook', 'icon' => 'facebook', 'url' => 'https://facebook.com/jane', 'sort_order' => 1]);

        $this->getJson('/api/card')
            ->assertOk()
            ->assertJsonPath('profile.name', 'Jane Doe')
            ->assertJsonPath('profile.email', 'jane@example.com')
            ->assertJsonPath('links.0.name', 'Facebook')
            ->assertJsonPath('links.1.name', 'GitHub')
            ->assertJsonPath('links.1.icon', 'github')
            ->assertJsonPath('links.1.url', 'https://github.com/jane');
    }

    public function test_photo_url_null_when_no_photo(): void
    {
        Profile::create(['name' => 'Jane Doe']);

        $this->getJson('/api/card')->assertOk()->assertJsonPath('profile.photo_url', null);
    }

    public function test_card_works_with_no_profile_yet(): void
    {
        $this->getJson('/api/card')->assertOk()->assertJsonStructure(['profile' => ['name'], 'links']);
    }

    public function test_cors_allows_frontend_origin(): void
    {
        $this->getJson('/api/card', ['Origin' => 'http://localhost:3000'])
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000');
    }
}
