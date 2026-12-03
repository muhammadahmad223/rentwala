<?php

namespace Tests\Feature;

use App\Models\Space;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PwaIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_has_pwa_metadata_and_install_control(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('/manifest.webmanifest')
            ->assertSee('/pwa.js')
            ->assertSee('apple-mobile-web-app-capable')
            ->assertSee('id="pwa-install-button"', false);
    }

    public function test_manifest_contains_expected_install_details_and_real_icons(): void
    {
        $manifest = json_decode(
            file_get_contents(public_path('manifest.webmanifest')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        $this->assertSame('RentWala', $manifest['name']);
        $this->assertSame('RentWala', $manifest['short_name']);
        $this->assertSame('/', $manifest['start_url']);
        $this->assertSame('/', $manifest['scope']);
        $this->assertSame('standalone', $manifest['display']);

        foreach ([192, 512] as $size) {
            $icon = collect($manifest['icons'])->firstWhere('sizes', "{$size}x{$size}");

            $this->assertNotNull($icon);
            $this->assertContains('maskable', explode(' ', $icon['purpose']));

            $dimensions = getimagesize(public_path($icon['src']));

            $this->assertNotFalse($dimensions);
            $this->assertSame($size, $dimensions[0]);
            $this->assertSame($size, $dimensions[1]);
        }

        $appleTouchIcon = getimagesize(public_path('icons/apple-touch-icon.png'));

        $this->assertNotFalse($appleTouchIcon);
        $this->assertSame(180, $appleTouchIcon[0]);
        $this->assertSame(180, $appleTouchIcon[1]);
    }

    public function test_offline_fallback_explains_that_changes_require_a_connection(): void
    {
        $offlinePage = file_get_contents(public_path('offline.html'));

        $this->assertStringContainsString("You're offline", $offlinePage);
        $this->assertStringContainsString('not saved offline', $offlinePage);
        $this->assertStringContainsString('window.location.reload()', $offlinePage);
    }

    public function test_authenticated_rental_pages_keep_rendering_with_the_pwa_shell(): void
    {
        $owner = User::factory()->create([
            'business_name' => 'RentWala Test Property',
            'business_type' => 'hostel',
            'onboarded' => true,
        ]);

        $this->actingAs($owner)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('/manifest.webmanifest')
            ->assertSee('/pwa.js');
    }

    public function test_room_management_page_still_renders(): void
    {
        $owner = User::factory()->create([
            'business_type' => 'hostel',
            'onboarded' => true,
        ]);

        $this->actingAs($owner)
            ->get('/rooms')
            ->assertOk();
    }

    public function test_resident_assignment_form_still_renders(): void
    {
        $owner = User::factory()->create([
            'business_type' => 'hostel',
            'onboarded' => true,
        ]);
        $space = Space::create([
            'owner_id' => $owner->id,
            'name' => 'Room 1',
            'beds' => 2,
            'rent' => 12000,
        ]);

        $this->actingAs($owner)
            ->get("/rooms/{$space->id}/assign")
            ->assertOk();
    }

    public function test_settings_page_shows_an_install_control(): void
    {
        $owner = User::factory()->create(['onboarded' => true]);

        $this->actingAs($owner)
            ->get('/settings')
            ->assertOk()
            ->assertSee('id="pwa-install-button"', false);
    }

    public function test_payment_history_still_renders_with_the_pwa_shell(): void
    {
        $owner = User::factory()->create(['onboarded' => true]);

        $this->actingAs($owner)
            ->get('/payments')
            ->assertOk()
            ->assertSee('/manifest.webmanifest')
            ->assertSee('/pwa.js');
    }

    public function test_logout_still_invalidates_the_authenticated_session(): void
    {
        $owner = User::factory()->create();

        $response = $this->actingAs($owner)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }
}
