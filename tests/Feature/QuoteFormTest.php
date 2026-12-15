<?php

namespace Tests\Feature;

use App\Mail\NewQuoteRequestMail;
use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\MakesQuoteData;
use Tests\TestCase;

/** PRD F2 (formulir) dan F7 (email ke pemilik). */
class QuoteFormTest extends TestCase
{
    use MakesQuoteData, RefreshDatabase;

    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = $this->makeService(['name' => 'Standard Cleaning']);
        config(['sparknest.owner_email' => 'owner@sparknest.test']);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name'           => 'Jane Visitor',
            'email'          => 'jane@example.test',
            'service_id'     => $this->service->id,
            'home_size'      => '3-4',
            'preferred_date' => now()->addDays(3)->toDateString(),
            'message'        => 'Please bring eco-friendly products.',
        ], $overrides);
    }

    // ---------- Berhasil ----------

    public function test_valid_request_is_saved_and_visitor_sees_success(): void
    {
        Mail::fake();

        $response = $this->post(route('quote-requests.store'), $this->payload());

        $response->assertRedirect(route('home') . '#quote')->assertSessionHas('success')->assertSessionHasNoErrors();

        $this->assertDatabaseHas('quote_requests', [
            'name'       => 'Jane Visitor',
            'email'      => 'jane@example.test',
            'service_id' => $this->service->id,
            'home_size'  => '3-4',
            'status'     => 'new', // PRD: status awal "new"
        ]);
    }

    public function test_success_panel_is_shown_after_redirect(): void
    {
        Mail::fake();

        $this->followingRedirects()
            ->post(route('quote-requests.store'), $this->payload())
            ->assertSee('Request sent');
    }

    public function test_optional_fields_can_be_left_empty(): void
    {
        Mail::fake();

        $this->post(route('quote-requests.store'), $this->payload(['preferred_date' => '', 'message' => '']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('quote_requests', [
            'email'          => 'jane@example.test',
            'preferred_date' => null,
            'message'        => null,
        ]);
    }

    public function test_today_is_an_allowed_preferred_date(): void
    {
        Mail::fake();

        $this->post(route('quote-requests.store'), $this->payload(['preferred_date' => now()->toDateString()]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('quote_requests', 1);
    }

    public function test_maximum_lengths_are_accepted(): void
    {
        Mail::fake();

        $this->post(route('quote-requests.store'), $this->payload([
            'name'    => str_repeat('a', 100),
            'message' => str_repeat('b', 1000),
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('quote_requests', 1);
    }

    public function test_every_home_size_option_is_accepted(): void
    {
        Mail::fake();

        foreach (array_keys(QuoteRequest::HOME_SIZES) as $size) {
            $this->post(route('quote-requests.store'), $this->payload(['home_size' => $size]))
                ->assertSessionHasNoErrors();
        }

        $this->assertDatabaseCount('quote_requests', count(QuoteRequest::HOME_SIZES));
    }

    // ---------- Gagal validasi ----------

    /** @return array<string, array{0: array<string, mixed>, 1: string}> */
    public static function invalidInputs(): array
    {
        return [
            'name missing'        => [['name' => ''], 'name'],
            'name too long'       => [['name' => str_repeat('a', 101)], 'name'],
            'email missing'       => [['email' => ''], 'email'],
            'email malformed'     => [['email' => 'not-an-email'], 'email'],
            'service missing'     => [['service_id' => ''], 'service_id'],
            'service not exists'  => [['service_id' => 999999], 'service_id'],
            'home size missing'   => [['home_size' => ''], 'home_size'],
            'home size unknown'   => [['home_size' => '10+'], 'home_size'],
            'date not a date'     => [['preferred_date' => '2026-13-45'], 'preferred_date'],
            'message too long'    => [['message' => str_repeat('b', 1001)], 'message'],
        ];
    }

    #[DataProvider('invalidInputs')]
    public function test_invalid_input_is_rejected_with_an_error_and_nothing_is_saved(array $overrides, string $field): void
    {
        Mail::fake();

        $this->from('/')
            ->post(route('quote-requests.store'), $this->payload($overrides))
            ->assertRedirect('/#quote')
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('quote_requests', 0);
        Mail::assertNothingSent();
    }

    public function test_past_date_is_rejected(): void
    {
        $this->post(route('quote-requests.store'), $this->payload(['preferred_date' => now()->subDay()->toDateString()]))
            ->assertSessionHasErrors(['preferred_date' => 'The preferred date cannot be in the past.']);

        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_inactive_service_cannot_be_requested(): void
    {
        $inactive = $this->makeService(['name' => 'Retired Cleaning', 'is_active' => false]);

        $this->post(route('quote-requests.store'), $this->payload(['service_id' => $inactive->id]))
            ->assertSessionHasErrors('service_id');

        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_status_cannot_be_set_by_the_visitor(): void
    {
        Mail::fake();

        $this->post(route('quote-requests.store'), $this->payload(['status' => 'replied']));

        $this->assertDatabaseHas('quote_requests', ['email' => 'jane@example.test', 'status' => 'new']);
    }

    public function test_old_input_is_kept_after_a_validation_error(): void
    {
        $this->from('/')
            ->post(route('quote-requests.store'), $this->payload(['email' => 'broken']))
            ->assertSessionHasInput('name', 'Jane Visitor');
    }

    // ---------- Email ke pemilik (F7) ----------

    public function test_owner_is_emailed_a_summary(): void
    {
        Mail::fake();

        $this->post(route('quote-requests.store'), $this->payload());

        Mail::assertSent(NewQuoteRequestMail::class, function (NewQuoteRequestMail $mail) {
            return $mail->hasTo('owner@sparknest.test')
                && $mail->hasReplyTo('jane@example.test')
                && $mail->hasSubject('New quote request from Jane Visitor');
        });
    }

    public function test_email_body_contains_the_details_and_escapes_html(): void
    {
        $quote = $this->makeRequest($this->service, ['name' => '<b>Bold</b> Bob', 'message' => '<script>x</script>']);

        $html = (new NewQuoteRequestMail($quote))->render();

        $this->assertStringContainsString('Standard Cleaning', $html);
        $this->assertStringNotContainsString('<script>x</script>', $html);
        $this->assertStringNotContainsString('<b>Bold</b>', $html);
    }

    public function test_request_is_saved_and_visitor_sees_success_when_the_mail_server_is_down(): void
    {
        // Meniru "Mailpit dimatikan": SMTP menunjuk ke port yang tidak ada.
        config([
            'mail.default'            => 'smtp',
            'mail.mailers.smtp.host'  => '127.0.0.1',
            'mail.mailers.smtp.port'  => 1,
        ]);

        $this->post(route('quote-requests.store'), $this->payload())
            ->assertRedirect(route('home') . '#quote')
            ->assertSessionHas('success')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('quote_requests', ['email' => 'jane@example.test']);
    }

    public function test_request_is_saved_when_no_owner_email_is_configured(): void
    {
        Mail::fake();
        config(['sparknest.owner_email' => null]);

        $this->post(route('quote-requests.store'), $this->payload())->assertSessionHas('success');

        $this->assertDatabaseCount('quote_requests', 1);
        Mail::assertNothingSent();
    }
}
