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
        Schema::create('configuration_definitions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('config_type', 96);
            $table->string('key', 160);
            $table->string('label');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->uuid('created_by_user_id')->nullable();
            $table->uuid('updated_by_user_id')->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('created_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->unique(['tenant_id', 'config_type', 'key']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'config_type', 'status']);
        });

        Schema::create('configuration_versions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('definition_id');
            $table->unsignedInteger('version');
            $table->unsignedInteger('revision')->default(1);
            $table->string('status', 32)->default('draft')->index();
            $table->json('payload')->nullable();
            $table->json('validation_result')->nullable();
            $table->text('change_summary')->nullable();
            $table->uuid('created_by_user_id')->nullable();
            $table->uuid('updated_by_user_id')->nullable();
            $table->uuid('published_by_user_id')->nullable();
            $table->timestampTz('published_at')->nullable();
            $table->timestampTz('deprecated_at')->nullable();
            $table->timestampTz('archived_at')->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_definitions')->cascadeOnDelete();
            $table->foreign('created_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('published_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->unique(['definition_id', 'version']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'definition_id', 'status']);
        });

        Schema::create('configuration_runtime_snapshots', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('definition_id');
            $table->uuid('source_version_id');
            $table->string('config_type', 96);
            $table->string('module_key', 160)->nullable();
            $table->unsignedInteger('snapshot_version');
            $table->string('cache_key', 255);
            $table->json('payload');
            $table->timestampTz('generated_at');
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_definitions')->cascadeOnDelete();
            $table->foreign(['source_version_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_versions')->cascadeOnDelete();
            $table->unique(['tenant_id', 'cache_key']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'config_type', 'module_key']);
            $table->index(['tenant_id', 'definition_id', 'snapshot_version']);
        });

        Schema::create('configuration_dependencies', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('source_definition_id');
            $table->uuid('source_version_id')->nullable();
            $table->uuid('target_definition_id')->nullable();
            $table->uuid('target_version_id')->nullable();
            $table->string('source_type', 96);
            $table->string('target_type', 96);
            $table->string('dependency_type', 96);
            $table->string('impact_level', 32)->default('informational')->index();
            $table->json('metadata')->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['source_definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_definitions')->cascadeOnDelete();
            $table->foreign(['source_version_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_versions')->cascadeOnDelete();
            $table->foreign(['target_definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_definitions');
            $table->foreign(['target_version_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_versions');
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'source_definition_id']);
            $table->index(['tenant_id', 'target_definition_id']);
            $table->index(['tenant_id', 'impact_level']);
        });

        Schema::create('configuration_publish_runs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('definition_id')->nullable();
            $table->uuid('version_id')->nullable();
            $table->string('status', 32)->default('pending')->index();
            $table->uuid('started_by_user_id')->nullable();
            $table->uuid('completed_by_user_id')->nullable();
            $table->json('result')->nullable();
            $table->json('blockers')->nullable();
            $table->json('warnings')->nullable();
            $table->json('informational_impacts')->nullable();
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->timestampsTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['definition_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_definitions');
            $table->foreign(['version_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('configuration_versions');
            $table->foreign('started_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('completed_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'definition_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuration_publish_runs');
        Schema::dropIfExists('configuration_dependencies');
        Schema::dropIfExists('configuration_runtime_snapshots');
        Schema::dropIfExists('configuration_versions');
        Schema::dropIfExists('configuration_definitions');
    }
};
