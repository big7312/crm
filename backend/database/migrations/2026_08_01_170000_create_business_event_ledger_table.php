<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('business_event_ledger', function (Blueprint $table): void {
            $table->uuid('event_id')->primary();
            $table->uuid('tenant_id');
            $table->string('event_type', 128);
            $table->string('entity_type', 128);
            $table->uuid('entity_id');
            $table->timestampTz('occurred_at');
            $table->uuid('actor_id')->nullable();
            $table->uuid('correlation_id');
            $table->uuid('causation_id')->nullable();
            $table->jsonb('metadata')->default('{}');
            $table->timestampTz('dispatched_at')->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('actor_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['tenant_id', 'occurred_at']);
            $table->index(['tenant_id', 'event_type', 'occurred_at']);
            $table->index(['tenant_id', 'entity_type', 'entity_id', 'occurred_at'], 'business_event_entity_tenant_idx');
            $table->index(['tenant_id', 'correlation_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_event_ledger');
    }
};
