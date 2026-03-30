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
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name');
            $table->text('description');
            $table->decimal('distance_km', 5, 2)->comment('Distance from Hatharaliyadda in km');
            $table->decimal('latitude',  10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('opening_times')->nullable();
            $table->string('entry_fee')->nullable()->comment('Free text, e.g. "LKR 500 adults"');
            $table->string('dress_code')->nullable()->comment('Required for religious sites');
            $table->string('trail_difficulty')->nullable()->comment('For hiking/adventure locations');
            $table->string('photography_rules')->nullable();
            $table->text('travel_tips')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
