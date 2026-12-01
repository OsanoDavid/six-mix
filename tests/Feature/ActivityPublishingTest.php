<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ActivityPublishingTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_publish_multiple_images_with_one_description_and_download_them(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l1sAAAAASUVORK5CYII=');

        $response = $this->actingAs($user)->post(route('activities.store'), [
            'title' => 'Study group photos',
            'category' => 'Photo',
            'description' => 'One caption for the photo set.',
            'images' => [
                UploadedFile::fake()->createWithContent('first.png', $png),
                UploadedFile::fake()->createWithContent('second.png', $png),
            ],
            'return_to' => 'dashboard',
        ]);

        $activity = Activity::query()->firstOrFail();
        $response->assertRedirect(route('member.dashboard'));
        $this->assertSame('One caption for the photo set.', $activity->description);
        $this->assertCount(2, $activity->images);

        foreach ($activity->images as $imageIndex => $imagePath) {
            Storage::disk('public')->assertExists($imagePath);
            $this->actingAs($user)
                ->get(route('activities.images.download', [$activity, $imageIndex]))
                ->assertOk();
        }

        $this->get(route('activities.images.show', [$activity, 0]))
            ->assertOk()
            ->assertHeader('content-type', 'image/png');

        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('Photo Gallery')
            ->assertSee('Study group photos')
            ->assertSee('Download');
    }

    public function test_activity_posts_require_a_date_and_location(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('member.dashboard'))
            ->post(route('activities.store'), [
                'title' => 'Group meetup',
                'category' => 'Event',
                'description' => 'Meet for a study session.',
            ])
            ->assertSessionHasErrors(['activity_date', 'location']);
    }

    public function test_member_dashboard_renders_the_post_type_chooser_and_welcome_message(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['success' => 'Welcome back to Six Mix!'])
            ->get(route('member.dashboard'))
            ->assertOk()
            ->assertSee('What would you like to post?')
            ->assertSee('Welcome back to Six Mix!')
            ->assertSee('name="images[]"', false);
    }
}
