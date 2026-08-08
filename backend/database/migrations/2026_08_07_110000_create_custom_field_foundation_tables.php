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
        Schema::create('custom_field_definitions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('configurable_module_id');
            $table->uuid('configuration_definition_id')->nullable();
            $table->string('api_name', 160);
            $table->string('label');
            $table->text('description')->nullable();
            $table->string('field_type', 64);
            $table->string('status', 32)->default('draft')->index();
            $table->boolean('is_system_defined')->default(false);
            $table->boolean('is_required')->default(false);
            $table->boolean('searchable')->default(false);
            $table->boolean('filterable')->default(false);
            $table->boolean('sortable')->default(false);
            $table->boolean('unique_value')->default(false);
            $table->string('sensitivity_classification', 64)->default('standard');
            $table->json('default_value')->nullable();
            $table->json('validation_rules')->nullable();
            $table->json('ui_options')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['configurable_module_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configurable_modules')->cascadeOnDelete();
            $table->foreign(['configuration_definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_definitions')->nullOnDelete();
            $table->unique(['tenant_id', 'configurable_module_id', 'api_name']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'field_type']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'sensitivity_classification']);
        });

        Schema::create('custom_field_options', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('custom_field_definition_id');
            $table->string('value', 160);
            $table->string('label');
            $table->unsignedInteger('display_order')->default(0);
            $table->string('color', 32)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['custom_field_definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('custom_field_definitions')->cascadeOnDelete();
            $table->unique(['tenant_id', 'custom_field_definition_id', 'value']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'custom_field_definition_id', 'display_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_field_options');
        Schema::dropIfExists('custom_field_definitions');
    }
};
