<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('create extension if not exists pgcrypto');
        }
    }

    public function down(): void
    {
        // Keep pgcrypto installed. Other migrations may depend on UUID generation.
    }
};
