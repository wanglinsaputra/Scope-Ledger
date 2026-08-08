<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Supabase warns when RLS is disabled on a table ("accessible by anyone
 * via the Data API"). The Laravel app connects with a privileged role that
 * bypasses RLS (owner/superuser), so enabling RLS with NO permissive
 * policies only blocks the public Data API / anon key — app queries keep
 * working and are unchanged.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', 'projects', 'log_items', 'payments'] as $table) {
            DB::statement("ALTER TABLE {$table} ENABLE ROW LEVEL SECURITY");
        }
    }

    public function down(): void
    {
        foreach (['users', 'projects', 'log_items', 'payments'] as $table) {
            DB::statement("ALTER TABLE {$table} DISABLE ROW LEVEL SECURITY");
        }
    }
};