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
        Schema::table('projects', function (Blueprint $table) {
            // Where the project goes on the homepage. Empty means it is only on the projects page.
            $table->string('section')->nullable();
            $table->string('theme')->default('dark');
            $table->string('button_text')->nullable();
            // The one visual shown with the project on the homepage.
            $table->json('cover')->nullable();
            // The case study, in order. "content" is shown when this is empty.
            $table->json('blocks')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['section', 'theme', 'button_text', 'cover', 'blocks']);
        });
    }
};
