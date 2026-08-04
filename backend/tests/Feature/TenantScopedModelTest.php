<?php

namespace Tests\Feature;

use App\Support\Tenant\BelongsToTenant;
use App\Support\Tenant\TenantContext;
use App\Support\Tenant\TenantContextMissingException;
use App\Support\Tenant\TenantScopeViolationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TenantScopedModelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('tenant_scoped_test_records', function (Blueprint $table): void {
            $table->id();
            $table->uuid('tenant_id')->index();
            $table->string('name');
            $table->timestamps();
        });
    }

    public function test_tenant_scoped_query_requires_context(): void
    {
        $this->expectException(TenantContextMissingException::class);

        TenantScopedTestRecord::query()->count();
    }

    public function test_tenant_context_scopes_queries(): void
    {
        DB::table('tenant_scoped_test_records')->insert([
            'tenant_id' => '00000000-0000-0000-0000-000000000001',
            'name' => 'Tenant A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('tenant_scoped_test_records')->insert([
            'tenant_id' => '00000000-0000-0000-0000-000000000002',
            'name' => 'Tenant B',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        app(TenantContext::class)->setTenant('00000000-0000-0000-0000-000000000001');

        $this->assertSame(1, TenantScopedTestRecord::query()->count());
        $this->assertSame('Tenant A', TenantScopedTestRecord::query()->firstOrFail()->name);
    }

    public function test_tenant_id_from_payload_cannot_override_context(): void
    {
        app(TenantContext::class)->setTenant('00000000-0000-0000-0000-000000000001');

        $this->expectException(TenantScopeViolationException::class);

        TenantScopedTestRecord::query()->create([
            'tenant_id' => '00000000-0000-0000-0000-000000000002',
            'name' => 'Wrong tenant',
        ]);
    }
}

class TenantScopedTestRecord extends Model
{
    use BelongsToTenant;

    protected $table = 'tenant_scoped_test_records';

    protected $fillable = [
        'tenant_id',
        'name',
    ];
}
