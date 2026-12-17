<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 25)->nullable()->after('email');
            $table->string('address', 255)->nullable()->after('phone');
            $table->foreignId('sector_id')->nullable()->after('address')->constrained('sectors')->nullOnDelete();
            $table->string('avatar_path')->nullable()->after('sector_id');
            $table->boolean('is_active')->default(true)->after('avatar_path')->index();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sector_id']);
            $table->dropColumn(['phone', 'address', 'sector_id', 'avatar_path', 'is_active', 'deleted_at']);
        });
    }
};
