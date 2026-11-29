<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('games', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->timestamps();
        });

        Schema::create('cards', function (Blueprint $t) {
            $t->id();
            $t->foreignId('game_id')->constrained()->cascadeOnDelete();
            $t->string('code')->unique();          // D001, P001
            $t->string('name');
            $t->text('description')->nullable();
            $t->string('rarity', 10)->nullable();  // C, R, SR
            $t->string('image')->nullable();
            $t->unsignedInteger('price_yen')->default(0);
            $t->unsignedInteger('price_idr')->default(0);
            $t->unsignedBigInteger('views')->default(0);
            $t->timestamps();
        });

        Schema::create('card_category', function (Blueprint $t) {
            $t->foreignId('card_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->primary(['card_id', 'category_id']);
        });

        Schema::create('stores', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('country')->default('Indonesia'); // Japan / Indonesia
            $t->string('url');
            $t->string('logo')->nullable();
            $t->decimal('rating', 2, 1)->default(0);
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('card_store', function (Blueprint $t) {
            $t->id();
            $t->foreignId('card_id')->constrained()->cascadeOnDelete();
            $t->foreignId('store_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('price')->default(0); // Yen jika toko Japan, Rupiah jika Indonesia
            $t->string('stock_status')->default('available');
            $t->timestamps();
            $t->unique(['card_id', 'store_id']);
        });
    }
    public function down(): void {
        foreach (['card_store', 'stores', 'card_category', 'cards', 'categories', 'games'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
