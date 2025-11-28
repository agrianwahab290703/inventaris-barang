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
        Schema::create('audits', function (Blueprint $table) {
            $table->id();
            $table->string('auditable_type'); // Model type (e.g., 'App\Models\Item')
            $table->unsignedBigInteger('auditable_id'); // Model ID
            $table->string('event'); // Event: created, updated, deleted
            $table->unsignedBigInteger('user_id')->nullable(); // Who made the change
            $table->json('old_values')->nullable(); // Old values before change
            $table->json('new_values')->nullable(); // New values after change
            $table->text('url')->nullable(); // Request URL
            $table->string('ip_address', 45)->nullable(); // User IP address
            $table->string('user_agent')->nullable(); // Browser info
            $table->timestamps();
            
            // Indexes
            $table->index(['auditable_type', 'auditable_id']);
            $table->index('user_id');
            $table->index('created_at');
            
            // Foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
