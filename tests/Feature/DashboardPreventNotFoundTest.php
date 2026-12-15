<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardPreventNotFoundTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string}>
     */
    public static function missingDashboardPathsProvider(): array
    {
        return [
            'dashboard root' => ['/dashboard'],
            'dashboard root with trailing slash' => ['/dashboard/'],
            'missing top-level dashboard path' => ['/dashboard/tidak-ada'],
            'missing nested management path' => ['/dashboard/management/tidak-ada'],
            'missing statistics root path' => ['/dashboard/statistics'],
        ];
    }

    #[DataProvider('missingDashboardPathsProvider')]
    public function test_unauthenticated_get_request_to_missing_dashboard_path_redirects_to_login(string $path): void
    {
        $response = $this->get($path);

        $response->assertRedirect(route('login'));
    }

    #[DataProvider('missingDashboardPathsProvider')]
    public function test_authenticated_get_request_to_missing_dashboard_path_redirects_to_guest_book_statistics(string $path): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($user)->get($path);

        $response->assertRedirect(route('guest-book-statistics-index'));
    }

    public function test_authenticated_get_request_to_dashboard_route_that_aborts_not_found_redirects_to_guest_book_statistics(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        Route::middleware(['web', 'auth.middleware', 'dashboard-prevent-not-found.middleware'])
            ->get('/dashboard/testing-abort-404', fn () => abort(404));

        $response = $this->actingAs($user)->get('/dashboard/testing-abort-404');

        $response->assertRedirect(route('guest-book-statistics-index'));
    }

    public function test_authenticated_get_request_to_dashboard_route_with_missing_model_redirects_to_guest_book_statistics(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        Route::middleware(['web', 'auth.middleware', 'dashboard-prevent-not-found.middleware'])
            ->get('/dashboard/testing-model-not-found', fn () => throw new ModelNotFoundException);

        $response = $this->actingAs($user)->get('/dashboard/testing-model-not-found');

        $response->assertRedirect(route('guest-book-statistics-index'));
    }

    public function test_non_get_request_to_missing_dashboard_path_returns_not_found(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->post('/dashboard/tidak-ada');

        $response->assertNotFound();
    }

    public function test_missing_public_route_outside_dashboard_still_returns_not_found(): void
    {
        $response = $this->get('/halaman-tidak-ada');

        $response->assertNotFound();
    }

    public function test_missing_api_route_under_api_dashboard_still_returns_not_found(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->getJson('/_api/dashboard/tidak-ada');

        $response->assertNotFound();
    }

    public function test_valid_dashboard_route_still_renders_normally(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($user)->get(route('guest-book-statistics-index'));

        $response->assertOk();
    }
}
