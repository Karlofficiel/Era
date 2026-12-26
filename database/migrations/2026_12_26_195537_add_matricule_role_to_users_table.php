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
    Schema::table('users', function (Blueprint $table) {
        $table->string('matricule')->unique();
        $table->foreignId('role_id')->constrained();
        $table->unsignedTinyInteger('niveau')->nullable();
        $table->string('filiere')->nullable();          // ex. GLO
        $table->enum('formation', ['classique', 'alternance'])->default('classique');
        $table->string('telephone')->nullable();
        $table->text('bio')->nullable();
        $table->string('localisation')->nullable();
        $table->string('photo')->nullable();
        $table->string('email')->nullable()->change();  // pas obligatoire
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
