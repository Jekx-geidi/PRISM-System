<?php

namespace Tests\Feature\Certificates;

use App\Actions\Certificates\CertificatePdf;
use App\Enums\Role;
use App\Models\Certificate;
use App\Models\CertificateRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

/**
 * PRD R03 issue step and Backend.md: PDF generated before the issued transition, orphan files cleaned
 * up on failure, private download for owner/secretary/captain only, captain revokes with a reason.
 */
class CertificateIssueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function staff(Role $role): User
    {
        return User::factory()->withRole($role)->withTwoFactor()->create();
    }

    private function issue(CertificateRequest $request, ?User $secretary = null): TestResponse
    {
        return $this->actingAs($secretary ?? $this->staff(Role::Secretary))
            ->post(route('staff.certificates.transition', $request), ['action' => 'issue', 'version' => $request->version]);
    }

    public function test_secretary_issues_an_approved_request_with_a_private_pdf(): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::APPROVED)->create();
        $secretary = $this->staff(Role::Secretary);

        $this->issue($request, $secretary)->assertRedirect(route('staff.certificates.show', $request));

        $request->refresh();
        $certificate = $request->certificate;
        $this->assertSame(CertificateRequest::ISSUED, $request->status);
        $this->assertNotNull($certificate);
        $this->assertSame($secretary->id, $certificate->issued_by);
        $this->assertSame(64, strlen($certificate->token_hash));
        Storage::disk('local')->assertExists($certificate->storage_key);
        $this->assertStringStartsWith('%PDF', (string) Storage::disk('local')->get($certificate->storage_key));
        $this->assertDatabaseHas('audit_events', ['action' => 'certificate_request.issued', 'resource_id' => $request->id, 'to_status' => CertificateRequest::ISSUED]);
    }

    public function test_cannot_issue_before_captain_approval(): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::UNDER_REVIEW)->create();

        $this->issue($request)->assertStatus(409);

        $this->assertDatabaseCount('certificates', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_captain_cannot_issue(): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::APPROVED)->create();

        $this->issue($request, $this->staff(Role::Captain))->assertForbidden();
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_failed_pdf_generation_leaves_the_request_approved(): void
    {
        $this->app->instance(CertificatePdf::class, new class extends CertificatePdf
        {
            public function render(CertificateRequest $request, string $serial, string $verifyUrl): string
            {
                throw new RuntimeException('renderer down');
            }
        });
        $request = CertificateRequest::factory()->status(CertificateRequest::APPROVED)->create();

        $this->issue($request)->assertStatus(503);

        $this->assertSame(CertificateRequest::APPROVED, $request->refresh()->status);
        $this->assertDatabaseCount('certificates', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_file_is_removed_when_the_issue_transaction_fails(): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::APPROVED)->create(['version' => 2]);

        // Rendering succeeds but the version check inside the transaction fails.
        $this->actingAs($this->staff(Role::Secretary))
            ->post(route('staff.certificates.transition', $request), ['action' => 'issue', 'version' => 1])
            ->assertStatus(409);

        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_owner_downloads_the_issued_pdf(): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::APPROVED)->create();
        $this->issue($request);
        $certificate = $request->refresh()->certificate;

        $this->actingAs($request->resident->user)->get(route('certificates.download', $request))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertDownload($certificate?->serial.'.pdf');

        $this->assertDatabaseHas('audit_events', ['action' => 'certificate.downloaded', 'resource_id' => $certificate?->id]);
    }

    public function test_download_responses_are_not_cached(): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::APPROVED)->create();
        $this->issue($request);

        $cacheControl = (string) $this->actingAs($request->resident->user)->get(route('certificates.download', $request))->headers->get('Cache-Control');

        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('private', $cacheControl);
    }

    /**
     * @return array<string, array{0: Role, 1: int}>
     */
    public static function downloaders(): array
    {
        return [
            'secretary may download' => [Role::Secretary, 200],
            'captain may download' => [Role::Captain, 200],
            'councilor gets 404' => [Role::Councilor, 404],
            'admin gets 404' => [Role::Admin, 404],
            'other resident gets 404' => [Role::Resident, 404],
        ];
    }

    #[DataProvider('downloaders')]
    public function test_download_access_by_role(Role $role, int $status): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::APPROVED)->create();
        $this->issue($request);

        $this->actingAs($this->staff($role))->get(route('certificates.download', $request))->assertStatus($status);
    }

    public function test_download_of_a_request_without_a_certificate_returns_404(): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::APPROVED)->create();

        $this->actingAs($request->resident->user)->get(route('certificates.download', $request))->assertNotFound();
    }

    public function test_captain_revokes_an_issued_certificate_with_a_reason(): void
    {
        $request = CertificateRequest::factory()->status(CertificateRequest::APPROVED)->create();
        $this->issue($request);
        $request->refresh();

        $this->actingAs($this->staff(Role::Captain))
            ->post(route('staff.certificates.transition', $request), ['action' => 'revoke', 'version' => $request->version, 'reason' => 'Issued in error (synthetic)'])
            ->assertRedirect(route('staff.certificates.show', $request));

        $request->refresh();
        $this->assertSame(CertificateRequest::REVOKED, $request->status);
        $this->assertNotNull($request->certificate?->revoked_at);
        $this->assertSame('Issued in error (synthetic)', $request->certificate?->revoked_reason);
        Storage::disk('local')->assertExists((string) $request->certificate?->storage_key);
        $this->assertDatabaseHas('audit_events', ['action' => 'certificate_request.revoked', 'resource_id' => $request->id, 'reason_code' => 'revoked_by_captain']);
    }

    public function test_revoked_certificate_cannot_be_downloaded(): void
    {
        $certificate = Certificate::factory()->create(['revoked_at' => now(), 'revoked_reason' => 'Synthetic']);
        $request = $certificate->request;
        $request->update(['status' => CertificateRequest::REVOKED]);

        $this->actingAs($request->resident->user)->get(route('certificates.download', $request))->assertNotFound();
    }

    public function test_secretary_cannot_revoke(): void
    {
        $certificate = Certificate::factory()->create();

        $this->actingAs($this->staff(Role::Secretary))
            ->post(route('staff.certificates.transition', $certificate->request), ['action' => 'revoke', 'version' => 1, 'reason' => 'Synthetic reason'])
            ->assertForbidden();
    }

    public function test_revoke_requires_a_reason(): void
    {
        $certificate = Certificate::factory()->create();

        $this->actingAs($this->staff(Role::Captain))
            ->post(route('staff.certificates.transition', $certificate->request), ['action' => 'revoke', 'version' => 1])
            ->assertSessionHasErrors('reason');
    }
}
