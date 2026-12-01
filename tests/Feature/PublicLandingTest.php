<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_message_renders_above_the_homepage_hero(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('You have been logged out.');

        $html = $response->getContent();
        $noticePosition = strpos($html, 'You have been logged out.');
        $heroPosition = strpos($html, '<!-- 90vh Hero Section');

        $this->assertNotFalse($noticePosition);
        $this->assertNotFalse($heroPosition);
        $this->assertLessThan($heroPosition, $noticePosition);
    }
}
