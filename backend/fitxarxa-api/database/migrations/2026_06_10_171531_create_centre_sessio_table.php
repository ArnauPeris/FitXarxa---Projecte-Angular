<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centre_sessio', function (Blueprint $table) {

            $table->id();

            $table->foreignId('centre_id')
                ->constrained('centres')
                ->onDelete('cascade');

            $table->foreignId('sessio_id')
                ->constrained('sessios')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centre_sessio');
    }
};
