<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rakes', function (Blueprint $table) {
            $table->id();
            $table->string('rake_number')->unique();
            $table->integer('wagon_count');
            $table->enum('maintenance_status', ['good', 'needed', 'under_maintenance'])->default('good');
            $table->foreignId('current_location_id')->nullable()->constrained('stations')->onDelete('set null');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rakes');
    }
};
