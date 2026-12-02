<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('niyyah_aims', function (Blueprint $table) {
            $table->id();
            $table->string('niyyah_name');
            $table->date('review_on')->nullable();
            $table->string('proof');
            $table->boolean('seen')->default(false);
            $table->unsignedInteger('weeks')->default(0);
            $table->string('sphere');
            $table->text('review')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niyyah_aims');
    }
};
