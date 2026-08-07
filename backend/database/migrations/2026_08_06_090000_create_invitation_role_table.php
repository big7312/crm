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
        Schema::table('invitations', function (Blueprint $table): void {
            $table->unique(['id', 'tenant_id']);
        });

        Schema::create('invitation_role', function (Blueprint $table): void {
            $table->uuid('tenant_id');
            $table->uuid('invitation_id');
            $table->uuid('role_id');
            $table->timestampsTz();

            $table->primary(['invitation_id', 'role_id']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign(['role_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('roles')->cascadeOnDelete();
            $table->foreign(['invitation_id', 'tenant_id'])->references(['id', 'tenant_id'])->on('invitations')->cascadeOnDelete();
            $table->index(['tenant_id', 'role_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitation_role');

        Schema::table('invitations', function (Blueprint $table): void {
            $table->dropUnique(['id', 'tenant_id']);
        });
    }
};
