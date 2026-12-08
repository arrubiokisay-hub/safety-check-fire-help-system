<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('address')->nullable();
    $table->string('contact')->nullable();
    $table->integer('household_members')->default(1);
    $table->string('status')->default('Active');
    $table->string('evac_assistance')->nullable();
    $table->boolean('special_needs')->default(false);
    $table->timestamps();
});
    }

    
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
