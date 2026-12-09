<?php

namespace Tests\Feature\Certificates;

use App\Models\Certificate;
use App\Models\CertificateRequest;
use App\Models\CertificateType;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Database.md contract for certificates: state check constraints, one certificate per request,
 * hashed verification tokens.
 */
class CertificateSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_status_outside_the_state_machine_is_rejected_by_the_database(): void
    {
        $request = CertificateRequest::factory()->create();

        $this->expectException(QueryException::class);
        DB::table('certificate_requests')->where('id', $request->id)->update(['status' => 'deleted']);
    }

    public function test_new_request_starts_submitted_at_version_one(): void
    {
        $request = CertificateRequest::factory()->create()->refresh();

        $this->assertSame(CertificateRequest::SUBMITTED, $request->status);
        $this->assertSame(1, $request->version);
    }

    public function test_only_one_certificate_can_exist_per_request(): void
    {
        $certificate = Certificate::factory()->create();

        $this->expectException(QueryException::class);
        Certificate::factory()->create(['request_id' => $certificate->request_id]);
    }

    public function test_revocation_requires_a_reason(): void
    {
        $certificate = Certificate::factory()->create();

        $this->expectException(QueryException::class);
        DB::table('certificates')->where('id', $certificate->id)->update(['revoked_at' => now(), 'revoked_reason' => null]);
    }

    public function test_certificate_type_names_are_unique(): void
    {
        CertificateType::factory()->create(['name' => 'Barangay Clearance']);

        $this->expectException(QueryException::class);
        CertificateType::factory()->create(['name' => 'Barangay Clearance']);
    }

    public function test_idempotency_keys_are_unique_per_user_route_and_key(): void
    {
        $request = CertificateRequest::factory()->create();
        $row = ['user_id' => $request->resident->user_id, 'route' => 'certificates.store', 'key' => 'abc', 'request_hash' => str_repeat('a', 64), 'response_reference' => $request->id, 'expires_at' => now()->addDay(), 'created_at' => now()];

        DB::table('idempotency_keys')->insert(['id' => (string) str()->uuid()] + $row);

        $this->expectException(QueryException::class);
        DB::table('idempotency_keys')->insert(['id' => (string) str()->uuid()] + $row);
    }
}
