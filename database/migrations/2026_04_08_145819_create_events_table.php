<?php

use App\Enums\EventType;
use App\Enums\ParticipationRole;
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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('event_name');
            $table->enum('event_type', EventType::values());
            $table->date('event_date');
            $table->date('event_end_date')->nullable();
            $table->string('organizer');
            $table->string('venue');
            $table->enum('participation_role', ParticipationRole::values());
            $table->text('description')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_name')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('poster_name')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('event_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
