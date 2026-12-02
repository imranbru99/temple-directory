<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('temple_rows', function (Blueprint $table) {
            $table->id();
            $table->string('temple_name');
            $table->string('priest_name');
            $table->string('city_name');
            $table->string('phone_no');
            $table->boolean('active')->default(false);
            $table->date('updated_on')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temple_rows');
    }
};
