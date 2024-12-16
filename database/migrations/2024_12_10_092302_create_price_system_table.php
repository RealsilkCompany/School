<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_systems', function (Blueprint $table) {
            $table->id('id'); // Primary Key
            $table->string('system_id')->unique(); // Unique System Identifier
            $table->string('featured_image')->nullable();
            $table->string('slider_image')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_priced')->default(false);
            $table->decimal('price_month', 10, 2)->nullable();
            $table->decimal('price_year', 10, 2)->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->boolean('buy_active')->default(false);
            $table->string('url_buy')->nullable();
            $table->boolean('demo_active')->default(false);
            $table->string('demo_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('price_system');
    }
};
