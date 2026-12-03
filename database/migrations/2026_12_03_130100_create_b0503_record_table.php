<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0503_record', function (Blueprint $table) {
            $table->id();
            $table->string('tag_no');
            $table->string('herd_name');
            $table->decimal('weight_kg', 12, 2)->default(0);
            $table->string('owner_name');
            $table->string('channel_name');
            $table->string('location_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0503_record');
    }
};
