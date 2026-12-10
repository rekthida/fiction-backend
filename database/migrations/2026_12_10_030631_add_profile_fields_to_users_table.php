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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 100)->unique()->after('name');

            $table->string('role', 20)
                ->default('user')
                ->after('password');

            $table->string('avatar')->nullable()->after('role');

            $table->text('bio')->nullable()->after('avatar');

            $table->string('phone', 30)->nullable()->after('bio');

            $table->string('status', 20)
                ->default('active')
                ->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);

            $table->dropColumn([
                'username',
                'role',
                'avatar',
                'bio',
                'phone',
                'status',
            ]);
        });
    }
};
