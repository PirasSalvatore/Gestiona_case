<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_tenant', function (Blueprint $table) {
            $table->dropForeign(['home_id']);
            $table->dropForeign(['user_id']);
            $table->dropUnique('home_tenant_home_id_user_id_unique');

            $table->unsignedBigInteger('user_id')->nullable()->change();

            $table->string('tenant_name')->nullable()->after('user_id');
            $table->string('tenant_email')->nullable()->after('tenant_name');
            $table->string('tenant_phone')->nullable()->after('tenant_email');

            $table->unique(['home_id', 'user_id'], 'home_tenant_home_user_unique');
            $table->foreign('home_id')->references('id')->on('homes')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('home_tenant', function (Blueprint $table) {
            $table->dropForeign(['home_id']);
            $table->dropForeign(['user_id']);
            $table->dropUnique('home_tenant_home_user_unique');

            $table->dropColumn(['tenant_name', 'tenant_email', 'tenant_phone']);
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->unique(['home_id', 'user_id'], 'home_tenant_home_id_user_id_unique');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
