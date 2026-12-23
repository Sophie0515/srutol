<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Create the "messages" table for the Contact form
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');                       // visitor's name
            $table->string('email');                      // visitor's email
            $table->text('message');                      // what they wrote
            $table->boolean('is_read')->default(false);   // false = new / unread
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
