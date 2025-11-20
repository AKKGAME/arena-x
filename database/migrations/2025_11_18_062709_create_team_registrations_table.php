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
    Schema::create('team_registrations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pubg_match_id')->constrained('pubg_matches')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // ဘယ် user က register လုပ်တာလဲ
        $table->integer('slot_id');
        $table->string('team_name');
        $table->string('status')->default('full'); // e.g., 'full', 'reserved'
        $table->string('captain_contact');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_registrations');
    }
};
