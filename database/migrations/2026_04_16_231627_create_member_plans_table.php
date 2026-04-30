<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up() {
        Schema::create('member_plans', function (Blueprint $table) 
        {
            $table->id();
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->string('membership_plan')->nullable(); // Make nullable
            $table->date('due_date')->nullable();          // Make nullable
            $table->string('status')->default('Pending');  // Default to Pending
            $table->timestamps();
        });
    }   

    public function down(): void
    {
        Schema::dropIfExists('member_plans');
    }
};