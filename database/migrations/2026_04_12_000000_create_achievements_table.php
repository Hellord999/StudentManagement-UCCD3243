<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('achievement_title');
            $table->enum('achievement_type', [
                'Award',
                'Certificate',
                'Recognition',
                'Competition Result',
                'Other',
            ]);
            $table->string('issuer');
            $table->date('date_received');
            $table->text('description')->nullable();
            $table->string('certificate_path')->nullable();
            $table->string('certificate_name')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('date_received');
            $table->index('achievement_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
