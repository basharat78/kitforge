<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Role: 'user' is a regular member, 'super_admin' can access /admin
            $table->enum('role', ['super_admin', 'user'])->default('user')->after('email');

            // Avatar: stores a file path. null means use generated initials avatar.
            $table->string('avatar')->nullable()->after('role');

            // Timezone: used later when displaying dates to the user in their local time
            $table->string('timezone', 100)->default('UTC')->after('avatar');

            // Two-factor auth columns — used in Phase 10. Added now so the schema is ready.
            $table->text('two_factor_secret')->nullable()->after('timezone');
            $table->boolean('two_factor_enabled')->default(false)->after('two_factor_secret');

            // Security audit: track when and from where the user last logged in
            $table->timestamp('last_login_at')->nullable()->after('two_factor_enabled');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at'); // 45 chars supports IPv6
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'avatar', 'timezone',
                'two_factor_secret', 'two_factor_enabled',
                'last_login_at', 'last_login_ip',
            ]);
        });
    }
};
