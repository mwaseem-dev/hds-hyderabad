<?php

namespace Tests\Feature\Admin;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimonialManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_guests_cannot_access_testimonials_admin(): void
    {
        $testimonial = Testimonial::factory()->create();

        $this->get(route('admin.testimonials.index'))->assertRedirect(route('login'));
        $this->get(route('admin.testimonials.create'))->assertRedirect(route('login'));
        $this->post(route('admin.testimonials.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.testimonials.edit', $testimonial))->assertRedirect(route('login'));
        $this->put(route('admin.testimonials.update', $testimonial), [])->assertRedirect(route('login'));
        $this->delete(route('admin.testimonials.destroy', $testimonial))->assertRedirect(route('login'));
    }

    public function test_admin_can_view_testimonials_index(): void
    {
        Testimonial::factory()->create([
            'name' => 'Dr. Sara Memon',
            'role' => 'Resident, Qasimabad',
            'rating' => 5,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.testimonials.index'))
            ->assertOk()
            ->assertSee('Customer Testimonials')
            ->assertSee('Dr. Sara Memon')
            ->assertSee('Resident, Qasimabad');
    }

    public function test_admin_can_create_testimonial(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.testimonials.store'), [
                'name' => 'Kamran Shah',
                'role' => 'Latifabad Unit 7',
                'message' => 'Super fast pickup from pharmacy at night. Very grateful!',
                'rating' => 5,
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('admin.testimonials.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('testimonials', [
            'name' => 'Kamran Shah',
            'role' => 'Latifabad Unit 7',
            'rating' => 5,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_create_testimonial_with_null_role(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.testimonials.store'), [
                'name' => 'Anonymous Customer',
                'role' => '',
                'message' => 'Always on time delivery.',
                'rating' => 4,
                'is_active' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('testimonials', [
            'name' => 'Anonymous Customer',
            'role' => null,
            'rating' => 4,
        ]);
    }

    public function test_validation_rejects_invalid_rating(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.testimonials.store'), [
                'name' => 'Ali Khan',
                'message' => 'Some feedback',
                'rating' => 6, // max is 5
            ]);

        $response->assertSessionHasErrors(['rating']);

        $responseZero = $this->actingAs($this->admin)
            ->post(route('admin.testimonials.store'), [
                'name' => 'Ali Khan',
                'message' => 'Some feedback',
                'rating' => 0, // min is 1
            ]);

        $responseZero->assertSessionHasErrors(['rating']);
    }

    public function test_admin_can_update_testimonial(): void
    {
        $testimonial = Testimonial::factory()->create([
            'name' => 'Original Name',
            'rating' => 3,
        ]);

        $response = $this->actingAs($this->admin)
            ->put(route('admin.testimonials.update', $testimonial), [
                'name' => 'Updated Name',
                'role' => 'Qasimabad Resident',
                'message' => 'Updated feedback message.',
                'rating' => 5,
                'is_active' => '0',
            ]);

        $response->assertRedirect(route('admin.testimonials.index'))
            ->assertSessionHas('success');

        $testimonial->refresh();
        $this->assertSame('Updated Name', $testimonial->name);
        $this->assertSame('Qasimabad Resident', $testimonial->role);
        $this->assertSame(5, $testimonial->rating);
        $this->assertFalse($testimonial->is_active);
    }

    public function test_admin_can_delete_testimonial(): void
    {
        $testimonial = Testimonial::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.testimonials.destroy', $testimonial));

        $response->assertRedirect(route('admin.testimonials.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('testimonials', [
            'id' => $testimonial->id,
        ]);
    }
}
