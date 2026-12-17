<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** On hosting the app lives under /backend, so no page may hardcode root-relative /admin URLs. */
class SubfolderUrlsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Simulate Apache serving the app from /backend/index.php (as on InfinityFree).
        $this->withServerVariables([
            'SCRIPT_NAME' => '/backend/index.php',
            'SCRIPT_FILENAME' => '/var/www/htdocs/backend/index.php',
            'PHP_SELF' => '/backend/index.php',
        ]);
    }

    private function page(string $path)
    {
        return $this->get('https://site.test/backend'.$path);
    }

    public function test_login_form_posts_inside_subfolder(): void
    {
        $this->page('/admin/login')
            ->assertSee('action="https://site.test/backend/admin/login"', false)
            ->assertDontSee('action="/admin', false);
    }

    public function test_admin_pages_have_no_root_relative_admin_urls(): void
    {
        $link = SocialLink::create(['name' => 'GitHub', 'icon' => 'github', 'url' => 'https://github.com/x', 'sort_order' => 1]);
        Profile::create(['name' => 'Me']);
        $this->actingAs(User::factory()->create());

        foreach (['/admin', '/admin/links', '/admin/links/create', "/admin/links/{$link->id}/edit", '/admin/showcase', '/admin/settings', '/admin/badges', '/admin/badges/create'] as $page) {
            $html = $this->page($page)->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('/(href|action)="\/admin/', $html, "Root-relative URL on $page");
            $this->assertStringContainsString('https://site.test/backend/admin', $html, "No subfolder URLs on $page");
        }
    }
}
