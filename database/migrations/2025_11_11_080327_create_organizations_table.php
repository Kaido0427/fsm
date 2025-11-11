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
        Schema::create('organizations', function (Blueprint $table) {
        $table->id();
        $table->string('organization_name');
        $table->string('website')->nullable();
        $table->string('phone')->nullable();
        $table->string('official_email');
        $table->string('official_address')->nullable();
        $table->string('contact_person');
        $table->string('contact_person_number');
        $table->string('contact_person_email');
        $table->string('affiliated_network')->nullable();
        $table->string('country');
        $table->string('scope');
        $table->string('login_email')->unique();
        $table->string('password');
    
        $table->timestamps();
          });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
