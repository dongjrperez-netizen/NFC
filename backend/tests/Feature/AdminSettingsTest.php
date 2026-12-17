<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_settings(): void
    {
        $this->get('/admin/settings')->assertRedirect('/admin/login');
        $this->put('/admin/settings', [])->assertRedirect('/admin/login');
    }

    public function test_layout_has_settings_menu_and_bottom_nav(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')->assertOk()
            ->assertSee('class="settings-menu"', false)
            ->assertSee('/admin/settings', false)
            ->assertSee('/admin/logout', false)
            ->assertSee('class="bottom-nav"', false)
            ->assertSeeInOrder(['class="settings-menu"', '/admin"', '/admin/settings', '/admin/logout'], false)
            ->assertSeeInOrder(['class="bottom-nav"', '/admin/links', '/admin/showcase', '/admin/badges'], false);
    }

    public function test_settings_page_shows_email(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'admin@example.com']))
            ->get('/admin/settings')->assertOk()->assertSee('admin@example.com');
    }

    public function test_change_password(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.com', 'password' => 'old-password']);

        $this->actingAs($user)->put('/admin/settings', [
            'email' => 'admin@example.com',
            'current_password' => 'old-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect('/admin/settings');

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_change_email_only_keeps_password(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.com', 'password' => 'old-password']);

        $this->actingAs($user)->put('/admin/settings', [
            'email' => 'new@example.com',
            'current_password' => 'old-password',
        ])->assertRedirect('/admin/settings');

        $this->assertSame('new@example.com', $user->fresh()->email);
        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.com', 'password' => 'old-password']);

        $this->actingAs($user)->put('/admin/settings', [
            'email' => 'hacker@example.com',
            'current_password' => 'wrong',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasErrors('current_password');

        $this->assertSame('admin@example.com', $user->fresh()->email);
        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_password_must_be_confirmed_and_min_8(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);

        $this->actingAs($user)->put('/admin/settings', [
            'email' => $user->email,
            'current_password' => 'old-password',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors('password');
    }
}
