<?php

declare(strict_types=1);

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
        Schema::create('works', function (Blueprint $table) {
            $table->string('isbn', 13)->unique()->primary();
            $table->foreignId('institution_id')
                ->constrained('institutions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('publisher');
            $table->string('origin_country', 100);
            $table->decimal('gross_weight', 8, 3);
            $table->decimal('net_weight', 8, 3);
            $table->string('unit_weight', 5);
            $table->boolean('is_hidden')->default(false);
            $table->string('image_path')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};
