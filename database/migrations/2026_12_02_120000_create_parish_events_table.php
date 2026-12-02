<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parish_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_name');
            $table->date('meets_on')->nullable();
            $table->string('room_name');
            $table->string('minister');
            $table->unsignedInteger('expected')->default(0);
            $table->string('kind');
            $table->text('bulletin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parish_events');
    }
};
