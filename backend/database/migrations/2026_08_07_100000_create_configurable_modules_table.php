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
        Schema::create('configurable_modules', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('key', 160);
            $table->string('singular_label');
            $table->string('plural_label');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->boolean('is_core')->default(false);
            $table->boolean('is_system_defined')->default(false);
            $table->boolean('is_operational')->default(false);
            $table->boolean('supports_custom_fields')->default(true);
            $table->boolean('supports_layouts')->default(true);
            $table->boolean('supports_list_views')->default(true);
            $table->boolean('searchable')->default(true);
            $table->string('primary_display_field_key', 160)->nullable();
            $table->string('ownership_policy', 64)->default('owner');
            $table->string('audit_policy', 64)->default('standard');
            $table->string('soft_delete_policy', 64)->default('supported');
            $table->string('source_phase', 16)->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->unique(['tenant_id', 'key']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'is_core']);
            $table->index(['tenant_id', 'is_operational']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configurable_modules');
    }
};
