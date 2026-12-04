<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_key');
            $table->date('visited_on')->index();
            $table->timestamps();
            $table->unique(['visitor_key', 'visited_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
