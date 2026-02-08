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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->string('device_sn')->index()->comment('Device serial number');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('biometric_id')->index()->comment('ID from biometric device');
            $table->dateTime('timestamp')->index();
            $table->integer('status')->default(0)->comment('0=check-in, 1=check-out, etc.');
            $table->integer('type')->default(0)->comment('attendance type / work code type');
            $table->integer('verified')->default(0)->nullable()->comment('verification mode');
            $table->string('work_code')->nullable();
            $table->timestamps();

            // Optional: composite index for faster queries
            $table->index(['biometric_id', 'timestamp']);
            $table->index(['user_id', 'timestamp']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
