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
            $table->string('mobile_number')->after('email');
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active')->after('password');
            $table->boolean('is_admin')->default(false)->after('status'); // <-- added this line
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('mobile_number');
            $table->dropColumn('status');
            $table->dropColumn('is_admin'); // <-- added this line
        });
    }
};
