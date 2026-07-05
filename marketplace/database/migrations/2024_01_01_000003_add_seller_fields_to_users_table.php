<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('seller_type')->default('private')->after('email'); // private|dealer|franchise
            $table->decimal('rating_avg', 3, 2)->default(0)->after('seller_type');
            $table->unsignedInteger('rating_count')->default(0)->after('rating_avg');
            $table->boolean('is_verified')->default(false)->after('rating_count');
            $table->string('phone')->nullable()->after('is_verified');
            $table->string('county')->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['seller_type', 'rating_avg', 'rating_count', 'is_verified', 'phone', 'county']);
        });
    }
};
