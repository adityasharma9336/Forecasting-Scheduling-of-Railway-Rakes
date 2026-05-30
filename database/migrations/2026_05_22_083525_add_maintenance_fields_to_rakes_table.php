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
        Schema::table('rakes', function (Blueprint $row) {
            $row->integer('total_trips')->default(0);
            $row->timestamp('last_maintained_at')->nullable();
            $row->integer('failure_probability')->default(0); // 0-100%
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rakes', function (Blueprint $row) {
            $row->dropColumn(['total_trips', 'last_maintained_at', 'failure_probability']);
        });
    }
};
