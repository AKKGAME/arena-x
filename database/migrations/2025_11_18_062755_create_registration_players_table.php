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
    Schema::create('registration_players', function (Blueprint $table) {
        $table->id();
        // TeamRegistration table နဲ့ ချိတ်ပါမယ်
        $table->foreignId('team_registration_id')->constrained('team_registrations')->onDelete('cascade');
        $table->string('ign'); // In-Game Name
        $table->string('pubg_id')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_players');
    }
};
