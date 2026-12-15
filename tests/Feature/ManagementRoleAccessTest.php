<?php

namespace Tests\Feature;

use App\Models\GuestBook;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagementRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<int, string>
     */
    private function managementPages(): array
    {
        return [
            route('dashboard.management.guest-book.index'),
            route('dashboard.management.guest-book-question.index'),
            route('survey-response-index'),
            route('survey-question-index'),
        ];
    }

    public function test_admin_can_view_statistics_operational_management_and_user_management_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('guest-book-statistics-index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('survey-statistics-index'))
            ->assertOk();

        foreach ([...$this->managementPages(), route('user-controller-index')] as $url) {
            $this->actingAs($admin)
                ->get($url)
                ->assertOk();
        }
    }

    public function test_admin_can_mutate_management_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $guestBook = GuestBook::factory()->create();
        $surveyResponse = SurveyResponse::factory()->create();

        $this->actingAs($admin)
            ->delete(route('delete-guest-book', $guestBook))
            ->assertRedirect();

        $this->assertSoftDeleted('guest_books', ['id' => $guestBook->id]);

        $this->actingAs($admin)
            ->delete(route('delete-survey-response', $surveyResponse))
            ->assertRedirect();

        $this->assertSoftDeleted('survey_responses', ['id' => $surveyResponse->id]);
    }

    public function test_non_admin_users_cannot_access_management_or_user_management_pages(): void
    {
        foreach (['intern', 'staff', 'superadmin'] as $legacyRole) {
            $user = User::factory()->create(['role' => $legacyRole]);

            foreach ([...$this->managementPages(), route('user-controller-index')] as $url) {
                $this->actingAs($user)
                    ->get($url)
                    ->assertRedirect(route('guest-book-statistics-index'));
            }
        }
    }

    public function test_non_admin_users_cannot_mutate_management_data(): void
    {
        $nonAdmin = User::factory()->create(['role' => 'staff']);
        $guestBook = GuestBook::factory()->create();
        $surveyResponse = SurveyResponse::factory()->create();

        $this->actingAs($nonAdmin)
            ->delete(route('delete-guest-book', $guestBook))
            ->assertRedirect(route('guest-book-statistics-index'));

        $this->assertNotSoftDeleted('guest_books', ['id' => $guestBook->id]);

        $this->actingAs($nonAdmin)
            ->delete(route('delete-survey-response', $surveyResponse))
            ->assertRedirect(route('guest-book-statistics-index'));

        $this->assertNotSoftDeleted('survey_responses', ['id' => $surveyResponse->id]);

        $this->actingAs($nonAdmin)
            ->post(route('create-guest-book-question'), [])
            ->assertRedirect(route('guest-book-statistics-index'));

        $this->actingAs($nonAdmin)
            ->post(route('create-survey-question'), [])
            ->assertRedirect(route('guest-book-statistics-index'));
    }
}
