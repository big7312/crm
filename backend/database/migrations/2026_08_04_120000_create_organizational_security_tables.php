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
        Schema::create('teams', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('parent_team_id')->nullable();
            $table->string('key', 96);
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->unique(['tenant_id', 'key']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'parent_team_id']);
            $table->index(['tenant_id', 'status']);
        });

        Schema::create('permissions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('key', 160)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('category', 64)->default('system')->index();
            $table->boolean('is_platform_protected')->default(true);
            $table->boolean('is_tenant_assignable')->default(false);
            $table->timestampsTz();
        });

        Schema::create('permission_sets', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('key', 96);
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->boolean('is_system_managed')->default(false);
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->unique(['tenant_id', 'key']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'status']);
        });

        Schema::create('permission_set_permissions', function (Blueprint $table): void {
            $table->uuid('permission_set_id');
            $table->uuid('permission_id');
            $table->timestampsTz();

            $table->primary(['permission_set_id', 'permission_id']);
            $table->foreign('permission_set_id')->references('id')->on('permission_sets')->cascadeOnDelete();
            $table->foreign('permission_id')->references('id')->on('permissions')->cascadeOnDelete();
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('key', 96);
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->boolean('is_system_managed')->default(false);
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->unique(['tenant_id', 'key']);
            $table->unique(['id', 'tenant_id']);
            $table->index(['tenant_id', 'status']);
        });

        Schema::create('role_permission_set', function (Blueprint $table): void {
            $table->uuid('tenant_id');
            $table->uuid('role_id');
            $table->uuid('permission_set_id');
            $table->timestampsTz();

            $table->primary(['role_id', 'permission_set_id']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['role_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('roles')->cascadeOnDelete();
            $table->foreign(['permission_set_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('permission_sets')->cascadeOnDelete();
            $table->index(['tenant_id', 'role_id']);
        });

        Schema::create('team_user', function (Blueprint $table): void {
            $table->uuid('tenant_id');
            $table->uuid('team_id');
            $table->uuid('user_id');
            $table->string('status', 32)->default('active')->index();
            $table->timestampsTz();

            $table->primary(['team_id', 'user_id']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['team_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('teams')->cascadeOnDelete();
            $table->foreign(['tenant_id', 'user_id'])->references(['tenant_id', 'user_id'])->on('tenant_user')->cascadeOnDelete();
            $table->index(['tenant_id', 'user_id']);
        });

        Schema::create('tenant_user_roles', function (Blueprint $table): void {
            $table->uuid('tenant_id');
            $table->uuid('user_id');
            $table->uuid('role_id');
            $table->timestampsTz();

            $table->primary(['tenant_id', 'user_id', 'role_id']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['tenant_id', 'user_id'])->references(['tenant_id', 'user_id'])->on('tenant_user')->cascadeOnDelete();
            $table->foreign(['role_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('roles')->cascadeOnDelete();
            $table->index(['tenant_id', 'role_id']);
        });

        Schema::create('invitations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('email');
            $table->uuid('invited_by_user_id')->nullable();
            $table->uuid('accepted_by_user_id')->nullable();
            $table->string('token_hash', 128)->unique();
            $table->string('status', 32)->default('pending')->index();
            $table->timestampTz('expires_at');
            $table->timestampTz('accepted_at')->nullable();
            $table->timestampTz('cancelled_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('invited_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('accepted_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['tenant_id', 'email', 'status']);
            $table->index(['tenant_id', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitations');
        Schema::dropIfExists('tenant_user_roles');
        Schema::dropIfExists('team_user');
        Schema::dropIfExists('role_permission_set');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('permission_set_permissions');
        Schema::dropIfExists('permission_sets');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('teams');
    }
};
