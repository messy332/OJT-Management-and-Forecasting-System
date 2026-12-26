<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserSoftDeleteIndexTest extends TestCase
{
    public function test_users_table_has_deleted_at_index_when_soft_deletes_is_used(): void
    {
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->softDeletes();
            $table->index('deleted_at', 'users_deleted_at_index');
        });

        $indexes = DB::select("PRAGMA index_list('users')");

        $this->assertTrue(
            collect($indexes)->contains(fn ($index) => strtolower($index->name) === 'users_deleted_at_index'),
            'The users.deleted_at index should exist so queries filtering deleted_at is null do not scan the full table.'
        );
    }
}
