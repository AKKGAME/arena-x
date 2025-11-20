<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('phone_number')->unique()->nullable()->after('email');
        
        $table->string('email')->nullable()->change();
        
        $table->dropUnique(['email']); 
        
        $table->timestamp('email_verified_at')->nullable()->change();
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('phone_number');
        $table->unique('email'); 
        $table->string('email')->change(); 
    });
}
};
