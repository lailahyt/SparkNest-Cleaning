<?php

namespace Tests\Feature\Admin;

use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesQuoteData;
use Tests\TestCase;

/** PRD F4 (daftar, detail, status) dan F5 (cari dan filter, bisa dipakai bersamaan). */
class RequestInboxTest extends TestCase
{
    use MakesQuoteData, RefreshDatabase;

    private Service $standard;
    private Service $deep;

    protected function setUp(): void
    {
        parent::setUp();

        $this->standard = $this->makeService(['name' => 'Standard Cleaning']);
        $this->deep = $this->makeService(['name' => 'Deep Cleaning']);

        $this->actingAs($this->makeAdmin());
    }

    /** Nama permintaan yang tampil di daftar, sesuai urutan. */
    private function listed(array $query = []): array
    {
        return $this->get(route('admin.requests.index', $query))
            ->assertOk()
            ->viewData('requests')
            ->pluck('name')
            ->all();
    }

    private function seedMixedRequests(): void
    {
        $this->makeRequest($this->standard, ['name' => 'Alice Anderson', 'email' => 'alice@mail.test', 'status' => 'new']);
        $this->makeRequest($this->deep, ['name' => 'Bob Brown', 'email' => 'bob@work.test', 'status' => 'new']);
        $this->makeRequest($this->standard, ['name' => 'Carol Clark', 'email' => 'carol@mail.test', 'status' => 'replied']);
        $this->makeRequest($this->deep, ['name' => 'Dave Davis', 'email' => 'dave@work.test', 'status' => 'replied']);
    }

    // ---------- Daftar ----------

    public function test_list_shows_newest_first(): void
    {
        $this->makeRequest($this->standard, ['name' => 'Oldest', 'created_at' => now()->subDays(3)]);
        $this->makeRequest($this->standard, ['name' => 'Newest', 'created_at' => now()->subHour()]);
        $this->makeRequest($this->standard, ['name' => 'Middle', 'created_at' => now()->subDay()]);

        $this->assertSame(['Newest', 'Middle', 'Oldest'], $this->listed());
    }

    public function test_list_is_paginated_by_10_and_page_links_keep_the_filters(): void
    {
        foreach (range(1, 12) as $i) {
            $this->makeRequest($this->standard, ['name' => 'Bulk ' . $i, 'created_at' => now()->subMinutes($i)]);
        }

        $this->assertCount(10, $this->listed(['q' => 'Bulk']));
        $this->assertCount(2, $this->listed(['q' => 'Bulk', 'page' => 2]));

        $this->get(route('admin.requests.index', ['q' => 'Bulk']))
            ->assertSee('q=Bulk', false)
            ->assertSee('page=2', false);
    }

    public function test_empty_list_still_opens(): void
    {
        $this->get(route('admin.requests.index'))->assertOk();
    }

    // ---------- Cari ----------

    public function test_search_by_name(): void
    {
        $this->seedMixedRequests();

        $this->assertSame(['Bob Brown'], $this->listed(['q' => 'Bob']));
    }

    public function test_search_by_email(): void
    {
        $this->seedMixedRequests();

        $this->assertEqualsCanonicalizing(['Bob Brown', 'Dave Davis'], $this->listed(['q' => '@work.test']));
    }

    public function test_search_ignores_letter_case(): void
    {
        $this->seedMixedRequests();

        $this->assertSame(['Carol Clark'], $this->listed(['q' => 'cAROL']));
    }

    public function test_search_with_no_match_returns_nothing(): void
    {
        $this->seedMixedRequests();

        $this->assertSame([], $this->listed(['q' => 'zzz-nobody']));
    }

    public function test_percent_sign_is_not_a_wildcard(): void
    {
        $this->seedMixedRequests();

        // "%" harus dicari sebagai huruf biasa, bukan "cocokkan semuanya".
        $this->assertNotContains('Alice Anderson', $this->listed(['q' => '%']));
        $this->assertSame([], $this->listed(['q' => '_____']));
    }

    // ---------- Filter ----------

    public function test_filter_by_status(): void
    {
        $this->seedMixedRequests();

        $this->assertEqualsCanonicalizing(['Alice Anderson', 'Bob Brown'], $this->listed(['status' => 'new']));
        $this->assertEqualsCanonicalizing(['Carol Clark', 'Dave Davis'], $this->listed(['status' => 'replied']));
    }

    public function test_filter_by_service(): void
    {
        $this->seedMixedRequests();

        $this->assertEqualsCanonicalizing(
            ['Alice Anderson', 'Carol Clark'],
            $this->listed(['service' => $this->standard->id]),
        );
    }

    public function test_search_status_and_service_work_together(): void
    {
        $this->seedMixedRequests();

        $this->assertSame(['Carol Clark'], $this->listed([
            'q'       => 'mail.test',
            'status'  => 'replied',
            'service' => $this->standard->id,
        ]));

        // Kombinasi yang tidak punya hasil.
        $this->assertSame([], $this->listed(['q' => 'Alice', 'status' => 'replied']));
    }

    public function test_requests_of_a_deactivated_service_can_still_be_filtered(): void
    {
        // PRD F6: layanan nonaktif hilang dari halaman depan, tetapi permintaan lamanya tetap ada.
        $this->makeRequest($this->deep, ['name' => 'Old Customer']);
        $this->deep->update(['is_active' => false]);

        $this->assertSame(['Old Customer'], $this->listed(['service' => $this->deep->id]));
    }

    public function test_unknown_status_in_the_url_is_ignored_without_an_error(): void
    {
        $this->seedMixedRequests();

        $this->assertCount(4, $this->listed(['status' => 'hacked']));
    }

    public function test_non_numeric_service_in_the_url_is_ignored_without_an_error(): void
    {
        $this->seedMixedRequests();

        $this->assertCount(4, $this->listed(['service' => 'abc']));
    }

    public function test_overlong_search_text_is_ignored_without_an_error(): void
    {
        $this->seedMixedRequests();

        $this->assertCount(4, $this->listed(['q' => str_repeat('a', 101)]));
    }

    // ---------- Detail dan status ----------

    public function test_detail_page_shows_the_request(): void
    {
        $quote = $this->makeRequest($this->standard, ['name' => 'Detail Person', 'message' => 'Please use the back door.']);

        $this->get(route('admin.requests.show', $quote))
            ->assertOk()
            ->assertSee('Detail Person')
            ->assertSee('Please use the back door.')
            ->assertSee('Standard Cleaning');
    }

    public function test_detail_page_escapes_visitor_input(): void
    {
        $quote = $this->makeRequest($this->standard, ['message' => '<script>alert(1)</script>']);

        $this->get(route('admin.requests.show', $quote))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_unknown_request_gives_404(): void
    {
        $this->get(route('admin.requests.show', ['quoteRequest' => 9999]))->assertNotFound();
    }

    public function test_back_link_returns_to_the_same_filtered_list(): void
    {
        $quote = $this->makeRequest($this->standard, ['name' => 'Alice Anderson']);

        $this->get(route('admin.requests.index', ['q' => 'Alice', 'status' => 'new']));

        $this->get(route('admin.requests.show', $quote))
            ->assertSee('q=Alice', false)
            ->assertSee('status=new', false);
    }

    public function test_status_can_be_switched_between_new_and_replied(): void
    {
        $quote = $this->makeRequest($this->standard);

        $this->patch(route('admin.requests.status', $quote), ['status' => 'replied'])
            ->assertRedirect(route('admin.requests.show', $quote))
            ->assertSessionHas('success');
        $this->assertSame('replied', $quote->fresh()->status);

        $this->patch(route('admin.requests.status', $quote), ['status' => 'new']);
        $this->assertSame('new', $quote->fresh()->status);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $quote = $this->makeRequest($this->standard);

        $this->patch(route('admin.requests.status', $quote), ['status' => 'archived'])
            ->assertSessionHasErrors('status');

        $this->assertSame('new', $quote->fresh()->status);
    }

    public function test_bulk_status_updates_only_the_selected_requests(): void
    {
        $a = $this->makeRequest($this->standard);
        $b = $this->makeRequest($this->standard);
        $c = $this->makeRequest($this->standard);

        $this->patch(route('admin.requests.bulk-status'), ['ids' => [$a->id, $b->id], 'status' => 'replied'])
            ->assertSessionHas('success');

        $this->assertSame('replied', $a->fresh()->status);
        $this->assertSame('replied', $b->fresh()->status);
        $this->assertSame('new', $c->fresh()->status);
    }

    public function test_bulk_status_needs_ids_that_exist(): void
    {
        $this->patch(route('admin.requests.bulk-status'), ['ids' => [], 'status' => 'replied'])
            ->assertSessionHasErrors('ids');

        $this->patch(route('admin.requests.bulk-status'), ['ids' => [9999], 'status' => 'replied'])
            ->assertSessionHasErrors('ids.0');
    }
}
