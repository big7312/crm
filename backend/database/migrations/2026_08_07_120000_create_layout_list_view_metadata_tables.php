<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuration_layouts', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('configurable_module_id');
            $table->uuid('configuration_definition_id');
            $table->string('key', 160);
            $table->string('label');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('draft')->index();
            $table->boolean('is_system_defined')->default(false);
            $table->boolean('is_default')->default(false);
            $table->json('applies_to_roles')->nullable();
            $table->json('ui_options')->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['configurable_module_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configurable_modules')->cascadeOnDelete();
            $table->foreign(['configuration_definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_definitions')->cascadeOnDelete();
            $table->unique(['tenant_id', 'configurable_module_id', 'key']);
            $table->unique(['tenant_id', 'configuration_definition_id']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'configurable_module_id', 'status']);
        });

        Schema::create('configuration_layout_sections', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('layout_id');
            $table->string('key', 160);
            $table->string('label');
            $table->text('description')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->unsignedSmallInteger('column_count')->default(1);
            $table->json('visibility_rule')->nullable();
            $table->json('ui_options')->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['layout_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_layouts')->cascadeOnDelete();
            $table->unique(['tenant_id', 'layout_id', 'key']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'layout_id', 'display_order']);
        });

        Schema::create('configuration_layout_fields', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('layout_section_id');
            $table->uuid('custom_field_definition_id');
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_readonly')->default(false);
            $table->boolean('is_hidden')->default(false);
            $table->string('presentation_width', 32)->default('full');
            $table->json('help_text')->nullable();
            $table->json('ui_options')->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['layout_section_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_layout_sections')->cascadeOnDelete();
            $table->foreign(['custom_field_definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('custom_field_definitions')->cascadeOnDelete();
            $table->unique(['tenant_id', 'layout_section_id', 'custom_field_definition_id']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'layout_section_id', 'display_order']);
        });

        Schema::create('configuration_list_views', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('configurable_module_id');
            $table->uuid('configuration_definition_id');
            $table->string('key', 160);
            $table->string('label');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('draft')->index();
            $table->string('visibility_scope', 32)->default('tenant')->index();
            $table->boolean('is_system_defined')->default(false);
            $table->boolean('is_default')->default(false);
            $table->json('filter_expression')->nullable();
            $table->json('sorts')->nullable();
            $table->json('ui_options')->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['configurable_module_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configurable_modules')->cascadeOnDelete();
            $table->foreign(['configuration_definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_definitions')->cascadeOnDelete();
            $table->unique(['tenant_id', 'configurable_module_id', 'key']);
            $table->unique(['tenant_id', 'configuration_definition_id']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'configurable_module_id', 'status']);
        });

        Schema::create('configuration_list_view_columns', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('list_view_id');
            $table->uuid('custom_field_definition_id');
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_sortable')->default(true);
            $table->string('width', 32)->nullable();
            $table->json('ui_options')->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['list_view_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_list_views')->cascadeOnDelete();
            $table->foreign(['custom_field_definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('custom_field_definitions')->cascadeOnDelete();
            $table->unique(['tenant_id', 'list_view_id', 'custom_field_definition_id']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'list_view_id', 'display_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuration_list_view_columns');
        Schema::dropIfExists('configuration_list_views');
        Schema::dropIfExists('configuration_layout_fields');
        Schema::dropIfExists('configuration_layout_sections');
        Schema::dropIfExists('configuration_layouts');
    }
};
