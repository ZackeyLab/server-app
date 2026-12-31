<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->foreignUlid('user_id')
                ->primary()->constrained('users')->cascadeOnDelete();
            $table->string('avatar')->nullable();
            $table->string('bio', 200)->nullable();
            $table->string('github_username', 39)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
