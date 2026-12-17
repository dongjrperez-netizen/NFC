<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function profileData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'New Name',
            'title' => 'New Title',
            'description' => 'About me',
            'phone' => '+639000000000',
            'email' => 'new@example.com',
            'location' => 'Manila',
            'portfolio_url' => 'https://example.com',
        ], $overrides);
    }

    public function test_profile_page_shows_current_values(): void
    {
        Profile::create(['name' => 'Old Name']);

        $this->get('/admin')->assertOk()->assertSee('Old Name');
    }

    public function test_update_profile(): void
    {
        Profile::create(['name' => 'Old Name']);

        $this->put('/admin', $this->profileData())->assertRedirect('/admin');

        $this->assertSame('New Name', Profile::first()->name);
        $this->assertSame('Manila', Profile::first()->location);
        $this->assertSame(1, Profile::count());
    }

    public function test_profile_requires_name_and_valid_email(): void
    {
        Profile::create(['name' => 'Old Name']);

        $this->put('/admin', $this->profileData(['name' => '', 'email' => 'not-an-email']))
            ->assertSessionHasErrors(['name', 'email']);
        $this->assertSame('Old Name', Profile::first()->name);
    }

    public function test_upload_photo(): void
    {
        Storage::fake('public');
        Profile::create(['name' => 'Old Name']);

        $this->put('/admin', $this->profileData(['photo' => UploadedFile::fake()->image('me.jpg')]))
            ->assertRedirect('/admin');

        $path = Profile::first()->photo_path;
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);
        $this->getJson('/api/card')->assertJsonPath('profile.photo_url', Storage::disk('public')->url($path));
    }

    public function test_remove_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile/old.jpg', 'x');
        Profile::create(['name' => 'Old Name', 'photo_path' => 'profile/old.jpg']);

        $this->put('/admin', $this->profileData(['remove_photo' => '1']))->assertRedirect('/admin');

        $this->assertNull(Profile::first()->photo_path);
        Storage::disk('public')->assertMissing('profile/old.jpg');
    }

    public function test_links_page_lists_links(): void
    {
        SocialLink::create(['name' => 'GitHub', 'icon' => 'github', 'url' => 'https://github.com/x', 'sort_order' => 1]);

        $this->get('/admin/links')->assertOk()->assertSee('GitHub');
    }

    public function test_create_link_goes_to_end(): void
    {
        SocialLink::create(['name' => 'GitHub', 'icon' => 'github', 'url' => 'https://github.com/x', 'sort_order' => 1]);

        $this->post('/admin/links', ['name' => 'My Site', 'icon' => 'web', 'url' => 'https://mysite.com'])
            ->assertRedirect('/admin/links');

        $link = SocialLink::where('name', 'My Site')->first();
        $this->assertNotNull($link);
        $this->assertSame(2, $link->sort_order);
    }

    public function test_invalid_link_is_rejected(): void
    {
        $this->post('/admin/links', ['name' => 'Bad', 'icon' => 'tiktok', 'url' => 'not a url'])
            ->assertSessionHasErrors(['icon', 'url']);
        $this->assertSame(0, SocialLink::count());
    }

    public function test_update_link(): void
    {
        $link = SocialLink::create(['name' => 'GitHub', 'icon' => 'github', 'url' => 'https://github.com/x', 'sort_order' => 1]);

        $this->put("/admin/links/{$link->id}", ['name' => 'GH', 'icon' => 'github', 'url' => 'https://github.com/y'])
            ->assertRedirect('/admin/links');

        $this->assertSame('https://github.com/y', $link->fresh()->url);
    }

    public function test_delete_link(): void
    {
        $link = SocialLink::create(['name' => 'GitHub', 'icon' => 'github', 'url' => 'https://github.com/x', 'sort_order' => 1]);

        $this->delete("/admin/links/{$link->id}")->assertRedirect('/admin/links');

        $this->assertSame(0, SocialLink::count());
    }

    public function test_move_link_up_and_down(): void
    {
        $a = SocialLink::create(['name' => 'A', 'icon' => 'web', 'url' => 'https://a.com', 'sort_order' => 1]);
        $b = SocialLink::create(['name' => 'B', 'icon' => 'web', 'url' => 'https://b.com', 'sort_order' => 2]);

        $this->post("/admin/links/{$b->id}/move/up")->assertRedirect('/admin/links');
        $this->assertSame(['B', 'A'], SocialLink::ordered()->pluck('name')->all());

        $this->post("/admin/links/{$b->id}/move/down")->assertRedirect('/admin/links');
        $this->assertSame(['A', 'B'], SocialLink::ordered()->pluck('name')->all());
    }

    public function test_move_at_edges_is_noop(): void
    {
        $a = SocialLink::create(['name' => 'A', 'icon' => 'web', 'url' => 'https://a.com', 'sort_order' => 1]);
        $b = SocialLink::create(['name' => 'B', 'icon' => 'web', 'url' => 'https://b.com', 'sort_order' => 2]);

        $this->post("/admin/links/{$a->id}/move/up")->assertRedirect('/admin/links');
        $this->post("/admin/links/{$b->id}/move/down")->assertRedirect('/admin/links');

        $this->assertSame(['A', 'B'], SocialLink::ordered()->pluck('name')->all());
    }
}
