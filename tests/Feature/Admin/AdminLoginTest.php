<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\Concerns\MakesQuoteData;
use Tests\TestCase;

/** PRD F3: halaman admin tidak bisa dibuka tanpa login, dan tidak ada pendaftaran akun. */
class AdminLoginTest extends TestCase
{
    use MakesQuoteData, RefreshDatabase;

    // ---------- Perlindungan halaman ----------

    /** @return array<string, array{0: string, 1: string, 2: array<string, mixed>}> */
    public static function protectedRoutes(): array
    {
        return [
            'requests list'      => ['get', 'admin.requests.index', []],
            'request detail'     => ['get', 'admin.requests.show', ['quoteRequest' => 1]],
            'request status'     => ['patch', 'admin.requests.status', ['quoteRequest' => 1]],
            'bulk status'        => ['patch', 'admin.requests.bulk-status', []],
            'services list'      => ['get', 'admin.services.index', []],
            'services create'    => ['get', 'admin.services.create', []],
            'services store'     => ['post', 'admin.services.store', []],
            'services edit'      => ['get', 'admin.services.edit', ['service' => 1]],
            'services update'    => ['put', 'admin.services.update', ['service' => 1]],
            'services toggle'    => ['patch', 'admin.services.toggle', ['service' => 1]],
            'admin home'         => ['get', 'admin.home', []],
            'logout'             => ['post', 'admin.logout', []],
        ];
    }

    #[DataProvider('protectedRoutes')]
    public function test_guests_are_redirected_to_the_login_page(string $method, string $route, array $params): void
    {
        $this->{$method}(route($route, $params))->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_login_page_is_shown_to_guests(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Admin login')
            ->assertSee('noindex', false); // halaman admin tidak boleh masuk mesin pencari
    }

    public function test_logged_in_admin_is_sent_away_from_the_login_page(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.requests.index'));
    }

    public function test_there_is_no_registration(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/admin/register')->assertNotFound();
        $this->post('/register', ['email' => 'x@example.test', 'password' => 'whatever-123'])->assertNotFound();
    }

    // ---------- Login ----------

    public function test_admin_can_log_in_with_correct_credentials(): void
    {
        $admin = $this->makeAdmin('correct-horse-battery');

        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'correct-horse-battery'])
            ->assertRedirect(route('admin.requests.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_returns_to_the_page_the_admin_originally_wanted(): void
    {
        $admin = $this->makeAdmin();

        $this->get(route('admin.services.index'))->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'correct-horse-battery'])
            ->assertRedirect(route('admin.services.index'));
    }

    public function test_admin_pages_open_after_login(): void
    {
        $this->actingAs($this->makeAdmin());

        $this->get(route('admin.requests.index'))->assertOk();
        $this->get(route('admin.services.index'))->assertOk();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $admin = $this->makeAdmin();

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'wrong-password'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email' => 'These credentials do not match our records.']);

        $this->assertGuest();
    }

    public function test_unknown_email_gets_the_same_message_as_a_wrong_password(): void
    {
        // Pesan yang sama mencegah orang menebak email mana yang terdaftar.
        $this->makeAdmin();

        $this->post(route('admin.login.store'), ['email' => 'nobody@sparknest.test', 'password' => 'whatever-123'])
            ->assertSessionHasErrors(['email' => 'These credentials do not match our records.']);

        $this->assertGuest();
    }

    public function test_email_and_password_are_required(): void
    {
        $this->post(route('admin.login.store'), [])->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_email_must_look_like_an_email(): void
    {
        $this->post(route('admin.login.store'), ['email' => 'not-an-email', 'password' => 'x'])
            ->assertSessionHasErrors('email');
    }

    public function test_login_is_blocked_after_too_many_failed_attempts(): void
    {
        $admin = $this->makeAdmin();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'wrong-' . $i]);
        }

        // Percobaan ke-6 ditolak walau password benar.
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'correct-horse-battery'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertStringContainsString(
            'Too many login attempts',
            session()->get('errors')->first('email'),
        );
    }

    // ---------- Logout ----------

    public function test_admin_can_log_out(): void
    {
        $this->actingAs($this->makeAdmin());

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $this->assertGuest();
        $this->get(route('admin.requests.index'))->assertRedirect(route('admin.login'));
    }

    public function test_logout_only_works_with_post(): void
    {
        $this->actingAs($this->makeAdmin());

        $this->get('/admin/logout')->assertStatus(405);

        $this->assertAuthenticated();
    }

    // ---------- Seeder akun admin ----------

    public function test_seeder_creates_the_admin_with_a_hashed_password_from_config(): void
    {
        config([
            'sparknest.admin.name'     => 'Owner',
            'sparknest.admin.email'    => 'owner@sparknest.test',
            'sparknest.admin.password' => 'seeded-password-123',
        ]);

        (new AdminUserSeeder())->run();

        $user = User::where('email', 'owner@sparknest.test')->firstOrFail();

        $this->assertNotSame('seeded-password-123', $user->password);
        $this->assertTrue(Hash::check('seeded-password-123', $user->password));
        $this->assertSame(1, User::count());
    }

    public function test_seeder_refuses_to_run_without_credentials_in_env(): void
    {
        config(['sparknest.admin.email' => null, 'sparknest.admin.password' => null]);

        $this->expectException(RuntimeException::class);

        (new AdminUserSeeder())->run();
    }
}
