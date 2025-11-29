<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('student')->after('email');
            $table->string('headline')->nullable()->after('role');
            $table->text('bio')->nullable()->after('headline');
            $table->string('avatar_path')->nullable()->after('bio');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'headline',
                'bio',
                'avatar_path',
                'last_login_at',
            ]);
        });
    }
};
