<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category');               // key dari config('company.categories')
            $table->string('genre')->nullable();       // label badge, mis. "Marketplace"
            $table->string('short_description');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price')->nullable();
            $table->json('platforms');                 // ["android","ios","web"]
            $table->string('status')->default('available'); // available (belum terjual) | sold
            $table->string('website_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('app_store_url')->nullable();
            $table->string('play_store_url')->nullable();
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('features')->nullable();
            $table->string('video_url')->nullable();
            $table->json('screenshots')->nullable();
            $table->timestamps();
        });

        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('info')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
        Schema::dropIfExists('products');
    }
};
