<?php

use HiEvents\DomainObjects\Enums\EventCategory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Update the enum to include the new CINEMA value
            $table->enum('category', EventCategory::valuesArray())
                ->default(EventCategory::OTHER->value)
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert enum values to the set without CINEMA
        $previousValues = [
            'SOCIAL', 'FOOD_DRINK', 'CHARITY',
            'MUSIC', 'ART', 'COMEDY', 'THEATER',
            'BUSINESS', 'TECH', 'EDUCATION', 'WORKSHOP',
            'SPORTS', 'FESTIVAL', 'NIGHTLIFE',
            'OTHER',
        ];

        Schema::table('events', function (Blueprint $table) use ($previousValues) {
            $table->enum('category', $previousValues)
                ->default('OTHER')
                ->change();
        });
    }
};


