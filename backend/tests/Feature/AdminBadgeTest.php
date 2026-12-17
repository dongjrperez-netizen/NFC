<?php

namespace Tests\Feature;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBadgeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function badge(int $order, string $url = 'https://example.com/b'): Badge
    {
        Storage::disk('public')->put("badges/b$order.png", 'x');

        return Badge::create(['image_path' => "badges/b$order.png", 'url' => $url, 'sort_order' => $order]);
    }

    public function test_guest_cannot_manage_badges(): void
    {
        $this->get('/admin/badges')->assertRedirect('/admin/login');
        $this->post('/admin/badges', [])->assertRedirect('/admin/login');
    }

    public function test_badges_page_lists_badges(): void
    {
        $this->badge(1, 'https://verify.example.com/abc');

        $this->actingAs(User::factory()->create())
            ->get('/admin/badges')->assertOk()->assertSee('https://verify.example.com/abc');
    }

    public function test_create_badge_with_image_and_link(): void
    {
        $this->badge(1);

        $this->actingAs(User::factory()->create())->post('/admin/badges', [
            'image' => UploadedFile::fake()->image('claude.png'),
            'url' => 'https://verify.example.com/claude',
        ])->assertRedirect('/admin/badges');

        $new = Badge::where('url', 'https://verify.example.com/claude')->first();
        $this->assertNotNull($new);
        $this->assertSame(2, $new->sort_order);
        Storage::disk('public')->assertExists($new->image_path);
    }

    public function test_create_requires_image_and_valid_url(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/badges', ['url' => 'not a url'])
            ->assertSessionHasErrors(['image', 'url']);

        $this->assertSame(0, Badge::count());
    }

    public function test_update_link_keeps_image_when_none_uploaded(): void
    {
        $badge = $this->badge(1);

        $this->actingAs(User::factory()->create())->put("/admin/badges/{$badge->id}", [
            'url' => 'https://new.example.com',
        ])->assertRedirect('/admin/badges');

        $this->assertSame('https://new.example.com', $badge->fresh()->url);
        $this->assertSame('badges/b1.png', $badge->fresh()->image_path);
    }

    public function test_update_with_new_image_replaces_old_file(): void
    {
        $badge = $this->badge(1);

        $this->actingAs(User::factory()->create())->put("/admin/badges/{$badge->id}", [
            'url' => 'https://example.com/b',
            'image' => UploadedFile::fake()->image('new.png'),
        ])->assertRedirect('/admin/badges');

        Storage::disk('public')->assertMissing('badges/b1.png');
        Storage::disk('public')->assertExists($badge->fresh()->image_path);
    }

    public function test_delete_badge_removes_file(): void
    {
        $badge = $this->badge(1);

        $this->actingAs(User::factory()->create())
            ->delete("/admin/badges/{$badge->id}")->assertRedirect('/admin/badges');

        $this->assertSame(0, Badge::count());
        Storage::disk('public')->assertMissing('badges/b1.png');
    }

    public function test_move_badges(): void
    {
        $a = $this->badge(1, 'https://a.com');
        $b = $this->badge(2, 'https://b.com');

        $this->actingAs(User::factory()->create())
            ->post("/admin/badges/{$b->id}/move/up")->assertRedirect('/admin/badges');
        $this->assertSame(['https://b.com', 'https://a.com'], Badge::ordered()->pluck('url')->all());

        $this->post("/admin/badges/{$a->id}/move/down")->assertRedirect('/admin/badges');
        $this->assertSame(['https://b.com', 'https://a.com'], Badge::ordered()->pluck('url')->all());
    }

    public function test_api_returns_ordered_badges(): void
    {
        $this->badge(2, 'https://second.com');
        $this->badge(1, 'https://first.com');

        $this->getJson('/api/card')
            ->assertJsonPath('badges.0.url', 'https://first.com')
            ->assertJsonPath('badges.1.url', 'https://second.com')
            ->assertJsonPath('badges.0.image_url', Storage::disk('public')->url('badges/b1.png'));
    }
}
