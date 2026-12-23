<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Create the "projects" table
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();                                 // project number (1, 2, 3...)
            $table->string('title');                      // project name (required)
            $table->text('description')->nullable();      // long text about the project
            $table->string('category')->nullable();       // example: Web, Mobile, Design
            $table->string('project_url')->nullable();    // link to the project
            $table->timestamps();                         // created_at and updated_at
        });
    }

    // Delete the table if we roll back
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
