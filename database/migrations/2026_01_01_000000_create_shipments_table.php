<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number')->unique();
            $table->string('sender_name');
            $table->text('sender_address')->nullable();
            $table->string('receiver_name');
            $table->text('receiver_address')->nullable();
            $table->string('destination_city')->nullable();
            $table->string('status')->default('Pending'); // Pending / In Transit / Delivered
            $table->timestamps(); // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};