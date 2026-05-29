<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('line', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 50)->unique();
            $table->time('start_time_operation');
            $table->time('end_time_operation');
            $table->enum('type', ['Tram', 'Bus', 'Nightliner']);
            $table->string('map')->nullable();
            $table->timestamps();
        });

        Schema::create('station', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 80);
            $table->string('position_station', 15)->nullable();
            $table->foreignId('line_id')->nullable()->constrained('line')->nullOnDelete();
            $table->timestamps();

            $table->unique(['line_id', 'position_station']);
        });

        Schema::create('vehicle', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 30);
            $table->unsignedInteger('capacity');
            $table->enum('type', ['Tram', 'Bus', 'Nightliner']);
            $table->foreignId('line_id')->nullable()->constrained('line')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('driver', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 45);
            $table->date('birth_date');
            $table->string('email', 50)->unique();
            $table->string('phone', 40);
            $table->string('avatar')->nullable();
            $table->foreignId('vehicle_id')->nullable()->unique()->constrained('vehicle')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver');
        Schema::dropIfExists('vehicle');
        Schema::dropIfExists('station');
        Schema::dropIfExists('line');
    }
};
