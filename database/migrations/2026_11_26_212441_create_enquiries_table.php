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
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();

            $table->string('name', 120);
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->enum('subject', ['myself', 'relative']);
            $table->string('area', 120)->nullable();
            $table->string('type', 80)->nullable();
            $table->string('method', 40)->nullable();
            $table->string('times', 255)->nullable();
            $table->text('notes')->nullable();

            $table->boolean('consent')->default(false);

            // basic audit trail (optional but useful for abuse handling)
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();

            $table->timestamps();

            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
