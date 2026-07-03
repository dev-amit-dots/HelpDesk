<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique()->index();
            $table->string('subject');
            $table->text('description');
            
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
            $table->string('priority')->default('Medium'); // Low, Medium, High, Critical
            $table->string('status')->default('New'); // New, Open, In Progress, Waiting for Customer, Resolved, Closed
            
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('assigned_agent_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamp('due_date')->nullable();
            $table->timestamps();
            
            // Add indexes for searching & filtering
            $table->index(['priority', 'status']);
            $table->index('customer_id');
            $table->index('assigned_agent_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
