<?php

namespace Tests\Feature\Certificates;

use App\Models\Certificate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

/**
 * PRD R11 / UAT TC-11: random public token returns minimal validity status; revoked is invalid.
 */
class VerifyCertificateTest extends TestCase
{
    use RefreshDatabase;

    private const TOKEN = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQ';

    public function test_valid_token_shows_minimal_details_without_personal_data(): void
    {
        $certificate = Certificate::factory()->withToken(self::TOKEN)->create();
        $resident = $certificate->request->resident;

        $response = $this->get(route('verify.show', self::TOKEN));

        $response->assertOk()
            ->assertHeader('Referrer-Policy', 'no-referrer')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('verify')
                ->where('result.status', 'valid')
                ->where('result.serial', $certificate->serial)
                ->where('result.type', $certificate->request->type->name)
                ->has('result.issued_at')
                ->missing('result.name')
                ->missing('result.purpose'));
        $this->assertStringNotContainsString($resident->family_name, $response->getContent() ?: '');
        $this->assertStringNotContainsString($certificate->request->purpose, $response->getContent() ?: '');
    }

    public function test_revoked_certificate_is_reported_invalid(): void
    {
        Certificate::factory()->withToken(self::TOKEN)->create(['revoked_at' => now(), 'revoked_reason' => 'Synthetic reason']);

        $this->get(route('verify.show', self::TOKEN))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('result.status', 'revoked')
                ->missing('result.revoked_reason'));
    }

    public function test_unknown_token_returns_not_found_status(): void
    {
        $this->get(route('verify.show', str_repeat('x', 43)))
            ->assertNotFound()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('verify')
                ->where('result', ['status' => 'not_found']));
    }

    public function test_malformed_token_returns_not_found_without_lookup(): void
    {
        $this->get('/verify/'.str_repeat('a', 200))->assertNotFound();
    }

    public function test_sequential_ids_cannot_be_used_to_verify(): void
    {
        $certificate = Certificate::factory()->create();

        $this->get('/verify/'.$certificate->id)->assertNotFound();
        $this->get('/verify/'.$certificate->serial)->assertNotFound();
    }

    public function test_verification_is_rate_limited(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->get(route('verify.show', str_repeat('y', 43)));
        }

        $this->get(route('verify.show', str_repeat('y', 43)))->assertStatus(429);
    }
}
