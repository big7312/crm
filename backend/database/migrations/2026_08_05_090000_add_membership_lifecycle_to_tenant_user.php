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
        Schema::table('tenant_user', function (Blueprint $table): void {
            $table->string('status', 32)->default('active')->after('user_id');
            $table->timestampTz('invited_at')->nullable()->after('status');
            $table->timestampTz('activated_at')->nullable()->after('invited_at');
            $table->timestampTz('suspended_at')->nullable()->after('activated_at');
            $table->timestampTz('removed_at')->nullable()->after('suspended_at');
            $table->timestampTz('last_accessed_at')->nullable()->after('removed_at');

            $table->index(['tenant_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenant_user', function (Blueprint $table): void {
            $table->dropIndex(['tenant_id', 'status']);
            $table->dropIndex(['user_id', 'status']);
            $table->dropColumn([
                'status',
                'invited_at',
                'activated_at',
                'suspended_at',
                'removed_at',
                'last_accessed_at',
            ]);
        });
    }
};
