<?php

namespace Tests\Feature;

use App\Models\BusinessEvent;
use App\Models\Tenant;
use App\Models\User;
use App\Support\EventLedger\BusinessEventEnvelope;
use App\Support\EventLedger\BusinessEventRecorded;
use App\Support\EventLedger\BusinessEventRecorder;
use App\Support\Tenant\TenantContext;
use App\Support\Tenant\TenantContextMissingException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class BusinessEventLedgerFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_event_ledger_table_exists(): void
    {
        $this->assertTrue(Schema::hasTable('business_event_ledger'));
        $this->assertTrue(Schema::hasColumns('business_event_ledger', [
            'event_id',
            'tenant_id',
            'event_type',
            'entity_type',
            'entity_id',
            'occurred_at',
            'actor_id',
            'correlation_id',
            'causation_id',
            'metadata',
            'dispatched_at',
        ]));
    }

    public function test_business_event_can_be_recorded_for_current_tenant(): void
    {
        Event::fake([BusinessEventRecorded::class]);

        [$tenant, $user] = $this->createTenantUser();
        app(TenantContext::class)->setTenant($tenant);

        $event = app(BusinessEventRecorder::class)->record(new BusinessEventEnvelope(
            eventType: 'FoundationEventRecorded',
            entityType: 'FoundationProbe',
            entityId: (string) Str::uuid(),
            metadata: ['source' => 'test'],
            actorId: $user->id,
            correlationId: (string) Str::uuid(),
        ));

        $this->assertSame($tenant->id, $event->tenant_id);
        $this->assertSame('FoundationEventRecorded', $event->event_type);
        $this->assertSame('FoundationProbe', $event->entity_type);
        $this->assertSame(['source' => 'test'], $event->metadata);
        $this->assertNotNull($event->dispatched_at);

        Event::assertDispatched(BusinessEventRecorded::class);
    }

    public function test_business_event_queries_require_tenant_context(): void
    {
        $this->expectException(TenantContextMissingException::class);

        BusinessEvent::query()->count();
    }

    public function test_business_event_queries_are_tenant_scoped(): void
    {
        [$tenantA] = $this->createTenantUser('Tenant A', 'tenant-a', 'tenant-a@example.test');
        [$tenantB] = $this->createTenantUser('Tenant B', 'tenant-b', 'tenant-b@example.test');

        app(TenantContext::class)->setTenant($tenantA);
        app(BusinessEventRecorder::class)->record(new BusinessEventEnvelope(
            eventType: 'FoundationEventRecorded',
            entityType: 'FoundationProbe',
            entityId: (string) Str::uuid(),
        ));

        app(TenantContext::class)->setTenant($tenantB);
        app(BusinessEventRecorder::class)->record(new BusinessEventEnvelope(
            eventType: 'FoundationEventRecorded',
            entityType: 'FoundationProbe',
            entityId: (string) Str::uuid(),
        ));

        app(TenantContext::class)->setTenant($tenantA);
        $this->assertSame(1, BusinessEvent::query()->count());

        app(TenantContext::class)->setTenant($tenantB);
        $this->assertSame(1, BusinessEvent::query()->count());
    }

    public function test_event_id_is_idempotent_within_tenant(): void
    {
        [$tenant] = $this->createTenantUser();
        app(TenantContext::class)->setTenant($tenant);

        $eventId = (string) Str::uuid();
        $entityId = (string) Str::uuid();

        $first = app(BusinessEventRecorder::class)->record(new BusinessEventEnvelope(
            eventType: 'FoundationEventRecorded',
            entityType: 'FoundationProbe',
            entityId: $entityId,
            eventId: $eventId,
            metadata: ['attempt' => 1],
        ));

        $second = app(BusinessEventRecorder::class)->record(new BusinessEventEnvelope(
            eventType: 'FoundationEventRecorded',
            entityType: 'FoundationProbe',
            entityId: $entityId,
            eventId: $eventId,
            metadata: ['attempt' => 2],
        ));

        $this->assertSame($first->event_id, $second->event_id);
        $this->assertSame(['attempt' => 1], $second->metadata);
        $this->assertSame(1, BusinessEvent::query()->count());
    }

    /**
     * @return array{Tenant, User}
     */
    private function createTenantUser(
        string $tenantName = 'Event Tenant',
        string $tenantSlug = 'event-tenant',
        string $email = 'event-user@example.test',
    ): array {
        $tenant = Tenant::create([
            'name' => $tenantName,
            'slug' => $tenantSlug,
        ]);

        $user = User::create([
            'name' => 'Event User',
            'email' => $email,
            'password' => Hash::make('Password123!'),
        ]);

        $tenant->users()->attach($user);

        return [$tenant, $user];
    }
}
