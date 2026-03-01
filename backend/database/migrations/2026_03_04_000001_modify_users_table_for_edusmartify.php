<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('uuid')->unique()->after('id');
            $table->string('first_name', 100)->after('uuid');
            $table->string('last_name', 100)->after('first_name');
            $table->string('phone', 20)->nullable()->after('email_verified_at');
            $table->string('avatar', 500)->nullable()->after('password');
            $table->text('bio')->nullable()->after('avatar');
            $table->string('locale', 5)->default('ar')->after('bio');
            $table->string('timezone', 50)->default('Asia/Riyadh')->after('locale');
            $table->boolean('is_active')->default(true)->after('timezone');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->text('two_factor_secret')->nullable()->after('last_login_ip');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_secret');
            $table->softDeletes();

            $table->index('is_active');
            $table->index('deleted_at');
        });

        // Drop the default 'name' column — we use first_name + last_name
        if (Schema::hasColumn('users', 'name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('name');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->dropColumn([
                'uuid', 'first_name', 'last_name', 'phone', 'avatar', 'bio',
                'locale', 'timezone', 'is_active', 'last_login_at', 'last_login_ip',
                'two_factor_secret', 'two_factor_confirmed_at', 'deleted_at',
            ]);
        });
    }
};
