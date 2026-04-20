<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // No-op: the base books table already defines `year` as integer.
        // Leaving this migration empty keeps fresh PostgreSQL deploys safe.
    }

    public function down(): void
    {
        // No-op for the same reason as up().
    }
};
