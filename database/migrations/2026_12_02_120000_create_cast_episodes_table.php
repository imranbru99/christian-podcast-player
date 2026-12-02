<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cast_episodes', function (Blueprint $table) {
            $table->id();
            $table->string('episode_title');
            $table->string('speaker_name');
            $table->date('heard_on')->nullable();
            $table->string('scripture');
            $table->unsignedInteger('paused_at')->default(0);
            $table->boolean('finished')->default(false);
            $table->text('takeaway')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cast_episodes');
    }
};
