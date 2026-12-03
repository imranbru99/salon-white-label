<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0715_diary', function (Blueprint $table) {
            $table->id();
            $table->string('witness_name');
            $table->decimal('cost_impact', 12, 2)->default(0);
            $table->text('diary_note')->nullable();
            $table->date('happened_on')->nullable();
            $table->boolean('closed_flag')->default(false);
            $table->text('entry_body')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0715_diary');
    }
};
