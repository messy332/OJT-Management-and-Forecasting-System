<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $sql = [
            "CREATE INDEX IF NOT EXISTS users_deleted_at_index ON users (deleted_at)",
            "CREATE INDEX IF NOT EXISTS users_role_id_index ON users (role_id)",
            "CREATE INDEX IF NOT EXISTS users_created_at_index ON users (created_at)",
            "CREATE INDEX IF NOT EXISTS personal_information_deleted_at_index ON personal_information (deleted_at)",
            "CREATE INDEX IF NOT EXISTS personal_information_created_at_index ON personal_information (created_at)",
            "CREATE INDEX IF NOT EXISTS school_information_deleted_at_index ON school_information (deleted_at)",
            "CREATE INDEX IF NOT EXISTS school_information_department_index ON school_information (department)",
            "CREATE INDEX IF NOT EXISTS ojt_infomation_deleted_at_index ON ojt_infomation (deleted_at)",
            "CREATE INDEX IF NOT EXISTS ojt_infomation_status_index ON ojt_infomation (ojt_status)",
            "CREATE INDEX IF NOT EXISTS ojt_infomation_created_at_index ON ojt_infomation (created_at)",
            "CREATE INDEX IF NOT EXISTS tasks_deleted_at_index ON tasks (deleted_at)",
            "CREATE INDEX IF NOT EXISTS tasks_status_index ON tasks (status)",
            "CREATE INDEX IF NOT EXISTS tasks_deadline_index ON tasks (deadline)",
        ];

        foreach ($sql as $query) {
            DB::statement($query);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $indexes = [
            'users_deleted_at_index',
            'users_role_id_index',
            'users_created_at_index',
            'personal_information_deleted_at_index',
            'personal_information_created_at_index',
            'school_information_deleted_at_index',
            'school_information_department_index',
            'ojt_infomation_deleted_at_index',
            'ojt_infomation_status_index',
            'ojt_infomation_created_at_index',
            'tasks_deleted_at_index',
            'tasks_status_index',
            'tasks_deadline_index',
        ];

        foreach ($indexes as $indexName) {
            DB::statement('DROP INDEX IF EXISTS ' . $indexName);
        }
    }
};
