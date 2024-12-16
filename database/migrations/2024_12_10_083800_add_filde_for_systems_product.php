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
        //
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_system')->nullable(); // إضافة عمود نصي
            $table->boolean('buy_active')->nullable(); 
            $table->text('url_buy')->nullable(); 
            $table->boolean('demo_active')->nullable(); 
            $table->text('demo_url')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['description', 'buy_active',"url_buy","demo_active","demo_url"]); // إزالة الأعمدة في حال الرجوع
        });
    }
};
