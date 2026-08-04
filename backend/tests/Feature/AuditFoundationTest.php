<?php

namespace Tests\Feature;

use App\Models\AuditLogEntry;
use App\Models\Tenant;
use App\Models\User;
use App\Support\Audit\AuditAction;
use App\Support\Audit\AuditEntryData;
use App\Support\Audit\AuditRecorder;
use App\Support\Tenant\TenantContext;
use App\Support\Tenant\TenantContextMissingException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuditFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_log_table_exists(): void
    {
        $this->assertTrue(Schema::hasTable('audit_log_entries'));
        $this->assertTrue(Schema::hasColumns('audit_log_entries', [
            'id',
            'tenant_id',
            'actor_id',
            'action',
            'entity_type',
            'entity_id',
            'before',
            'after',
            'metadata',
            'correlation_id',
            'occurred_at',
        ]));
    }

    public function test_audit_entry_can_be_recorded_for_current_tenant(): void
    {
        [$tenant, $user] = $this->createTenantUser();
        app(TenantContext::class)->setTenant($tenant);

        $entry = app(AuditRecorder::class)->record(new AuditEntryData(
            action: AuditAction::UPDATED,
            entityType: 'FoundationProbe',
            entityId: (string) Str::uuid(),
            before: ['name' => 'Before'],
            after: ['name' => 'After'],
            metadata: ['reason' => 'test'],
            actorId: $user->id,
            correlationId: (string) Str::uuid(),
        ));

        $this->assertSame($tenant->id, $entry->tenant_id);
        $this->assertSame($user->id, $entry->actor_id);
        $this->assertSame(AuditAction::UPDATED, $entry->action);
        $this->assertSame('FoundationProbe', $entry->entity_type);
        $this->assertSame(['name' => 'Before'], $entry->before);
        $this->assertSame(['name' => 'After'], $entry->after);
        $this->assertSame(['reason' => 'test'], $entry->metadata);
    }

    public function test_sensitive_values_are_redacted(): void
    {
        [$tenant] = $this->createTenantUser();
        app(TenantContext::class)->setTenant($tenant);

        $entry = app(AuditRecorder::class)->record(new AuditEntryData(
            action: AuditAction::CREATED,
            entityType: 'FoundationProbe',
            entityId: (string) Str::uuid(),
            before: null,
            after: [
                'name' => 'Visible',
                'password' => 'Secret123!',
                'nested' => [
                    'api_key' => 'secret-key',
                ],
            ],
            metadata: [
                'authorization_header' => 'Bearer abc',
            ],
        ));

        $this->assertSame('Visible', $entry->after['name']);
        $this->assertSame('[redacted]', $entry->after['password']);
        $this->assertSame('[redacted]', $entry->after['nested']['api_key']);
        $this->assertSame('[redacted]', $entry->metadata['authorization_header']);
    }

    public function test_audit_queries_require_tenant_context(): void
    {
        $this->expectException(TenantContextMissingException::class);

        AuditLogEntry::query()->count();
    }

    public function test_audit_queries_are_tenant_scoped(): void
    {
        [$tenantA] = $this->createTenantUser('Tenant A', 'audit-tenant-a', 'audit-a@example.test');
        [$tenantB] = $this->createTenantUser('Tenant B', 'audit-tenant-b', 'audit-b@example.test');

        app(TenantContext::class)->setTenant($tenantA);
        app(AuditRecorder::class)->record(new AuditEntryData(
            action: AuditAction::CREATED,
            entityType: 'FoundationProbe',
            entityId: (string) Str::uuid(),
        ));

        app(TenantContext::class)->setTenant($tenantB);
        app(AuditRecorder::class)->record(new AuditEntryData(
            action: AuditAction::CREATED,
            entityType: 'FoundationProbe',
            entityId: (string) Str::uuid(),
        ));

        app(TenantContext::class)->setTenant($tenantA);
        $this->assertSame(1, AuditLogEntry::query()->count());

        app(TenantContext::class)->setTenant($tenantB);
        $this->assertSame(1, AuditLogEntry::query()->count());
    }

    /**
     * @return array{Tenant, User}
     */
    private function createTenantUser(
        string $tenantName = 'Audit Tenant',
        string $tenantSlug = 'audit-tenant',
        string $email = 'audit-user@example.test',
    ): array {
        $tenant = Tenant::create([
            'name' => $tenantName,
            'slug' => $tenantSlug,
        ]);

        $user = User::create([
            'name' => 'Audit User',
            'email' => $email,
            'password' => Hash::make('Password123!'),
        ]);

        $tenant->users()->attach($user);

        return [$tenant, $user];
    }
}
