<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_accounts', function (Blueprint $table) {
            $table->string('name')->default('Divine Water Admin');
            $table->string('pin_hash');
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('admin_accounts', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'pin_hash',
                'is_active',
            ]);
        });
    }
};
