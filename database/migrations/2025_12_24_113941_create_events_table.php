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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->foreignId('event_category_id')
                ->constrained('event_categories')
                ->cascadeOnDelete();
             // Organizer is admin or faculty
             // Created by reference
            $table->string('created_by');
           
            $table->enum('organizer_type', ['admin', 'faculty']);
             // this 
            $table->unsignedBigInteger('organizer_id');

            // Event start datetime and end datetime
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');

            $table->string('venue');
            $table->enum('mode', ['offline', 'online', 'hybrid']);
            $table->string('meeting_link')->nullable();

            $table->integer('max_participants')->nullable();
            $table->dateTime('registration_deadline')->nullable();

            $table->string('banner_image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('visibility', ['public', 'private'])->default('public');
            $table->timestamps();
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
