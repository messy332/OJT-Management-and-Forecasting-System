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
        // Add hierarchical access columns to key tables
        $tables = [
            'ojt_infomation',
            'attendance_records', 
            'evaluations',
            'announcements',
            'offices'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    // Determine the primary key column for each table
                    $primaryKey = match($tableName) {
                        'ojt_infomation' => 'ojt_id',
                        'attendance_records' => 'attend_id',
                        default => 'id'
                    };

                    $table->unsignedBigInteger('created_by')->nullable()->after($primaryKey);
                    $table->string('created_by_role')->nullable()->after('created_by');
                    $table->unsignedBigInteger('updated_by')->nullable()->after('created_by_role');
                    $table->string('updated_by_role')->nullable()->after('updated_by');

                    // Admin override tracking
                    $table->boolean('admin_override')->default(false)->after('updated_by_role');
                    $table->unsignedBigInteger('admin_override_by')->nullable()->after('admin_override');
                    $table->timestamp('admin_override_at')->nullable()->after('admin_override_by');
                    $table->string('admin_override_action')->nullable()->after('admin_override_at');
                    $table->text('admin_override_reason')->nullable()->after('admin_override_action');

                    // Foreign key constraints
                    $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
                    $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
                    $table->foreign('admin_override_by')->references('id')->on('users')->onDelete('set null');
                });
            }
        }

        // Create admin overrides log table
        Schema::create('admin_overrides', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id');
            $table->string('target_role'); // supervisor, coordinator
            $table->string('target_record_type'); // evaluation, attendance, etc.
            $table->unsignedBigInteger('target_record_id');
            $table->string('action'); // modified, deleted, approved, rejected
            $table->text('reason')->nullable();
            $table->json('original_data')->nullable(); // Store original data before override
            $table->timestamps();
            
            $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['target_record_type', 'target_record_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_overrides');
        
        $tables = [
            'ojt_infomation',
            'attendance_records', 
            'evaluations',
            'announcements',
            'offices'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropForeign(['created_by']);
                    $table->dropForeign(['updated_by']);
                    $table->dropForeign(['admin_override_by']);
                    
                    $table->dropColumn([
                        'created_by',
                        'created_by_role',
                        'updated_by',
                        'updated_by_role',
                        'admin_override',
                        'admin_override_by',
                        'admin_override_at',
                        'admin_override_action',
                        'admin_override_reason'
                    ]);
                });
            }
        }
    }
};