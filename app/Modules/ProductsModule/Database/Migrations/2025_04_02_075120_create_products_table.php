<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('products', static function (Blueprint $table): void {
            $table->id();
            $table->addUuidColumn();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('price');
            $table->integer('quantity_in_storage');
            $table->addIsActiveColumn();
            $table->addSortOrderColumn();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
