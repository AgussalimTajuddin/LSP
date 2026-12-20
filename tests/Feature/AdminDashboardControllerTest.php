<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\FirestoreService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Fakes\FakeAdminFirestoreService;
use Tests\TestCase;

class AdminDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_is_forbidden_from_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_dashboard_displays_firestore_applicants_and_counts(): void
    {
        $this->bindFirestoreService();
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('REG-LSP2K-2026-0001');
        $response->assertSee('Asesi Contoh');
        $response->assertSee('Total pendaftar');
    }

    public function test_admin_can_update_an_applicant_status(): void
    {
        $firestore = $this->bindFirestoreService();
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(
            route('admin.applicants.status', 'REG-LSP2K-2026-0001'),
            ['status' => 'Asesmen dijadwalkan'],
        );

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('success', 'Status pendaftar berhasil diperbarui.');
        $this->assertSame(
            ['REG-LSP2K-2026-0001' => 'Asesmen dijadwalkan'],
            $firestore->updatedStatuses,
        );
    }

    public function test_status_update_rejects_a_malformed_registration_number(): void
    {
        $firestore = $this->bindFirestoreService();
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(
            route('admin.applicants.status', 'invalid'),
            ['status' => 'Asesmen dijadwalkan'],
        );

        $response->assertNotFound();
        $this->assertSame([], $firestore->updatedStatuses);
    }

    public function test_admin_cannot_set_an_unrecognized_applicant_status(): void
    {
        $firestore = $this->bindFirestoreService();
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(
            route('admin.applicants.status', 'REG-LSP2K-2026-0001'),
            ['status' => 'Arbitrary value'],
        );

        $response->assertSessionHasErrors('status');
        $this->assertSame([], $firestore->updatedStatuses);
    }

    public function test_dashboard_escapes_applicant_names(): void
    {
        $firestore = $this->bindFirestoreService();
        $firestore->applicants[0]['name'] = '<script>alert(1)</script>';
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('<script>alert(1)</script>');
        $response->assertDontSee('<script>alert(1)</script>', false);
    }

    private function bindFirestoreService(): FakeAdminFirestoreService
    {
        $firestore = new FakeAdminFirestoreService;
        $this->app->instance(FirestoreService::class, $firestore);

        return $firestore;
    }
}
