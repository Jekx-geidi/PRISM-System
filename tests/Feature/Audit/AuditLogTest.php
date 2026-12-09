<?php

namespace Tests\Feature\Audit;

use App\Models\AuditEvent;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * PRD R10 / Database.md: audit append-only, correlation IDs, no sensitive content.
 */
class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_response_carries_a_correlation_id(): void
    {
        $response = $this->get('/up');

        $this->assertTrue(Str::isUuid((string) $response->headers->get('X-Correlation-Id')));
    }

    public function test_record_captures_actor_resource_status_and_correlation_id(): void
    {
        $actor = User::factory()->create();
        $this->actingAs($actor);
        Context::add('correlation_id', $correlation = (string) Str::uuid());

        Audit::record('resident.verified', 'resident', $resourceId = (string) Str::uuid(), from: 'pending', to: 'verified');

        $event = AuditEvent::query()->sole();
        $this->assertSame($actor->id, $event->actor_id);
        $this->assertSame('resident.verified', $event->action);
        $this->assertSame('resident', $event->resource_type);
        $this->assertSame($resourceId, $event->resource_id);
        $this->assertSame('pending', $event->from_status);
        $this->assertSame('verified', $event->to_status);
        $this->assertSame($correlation, $event->correlation_id);
    }

    public function test_record_without_request_context_still_gets_a_correlation_id(): void
    {
        Audit::record('system.check', 'system', null);

        $this->assertTrue(Str::isUuid(AuditEvent::query()->sole()->correlation_id));
    }

    public function test_database_rejects_updates_to_audit_events(): void
    {
        Audit::record('system.check', 'system', null);

        $this->expectException(QueryException::class);
        DB::table('audit_events')->update(['action' => 'tampered']);
    }

    public function test_database_rejects_deletes_of_audit_events(): void
    {
        Audit::record('system.check', 'system', null);

        $this->expectException(QueryException::class);
        DB::table('audit_events')->delete();
    }

    public function test_database_rejects_truncation_of_audit_events(): void
    {
        $this->expectException(QueryException::class);
        DB::statement('TRUNCATE audit_events');
    }
}
