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
        Schema::create('order_system', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->enum('price_system', ['price', 'system'])->default('system');
            $table->unsignedBigInteger('system_id')->nullable();
            $table->string('order_number')->unique(); // حقل الأرقام العشوائية
            $table->string('customer_name'); 
            $table->string('customer_phone'); 
            $table->string('customer_email'); 
            $table->string('customer_address'); 
            $table->string('customer_zip_code'); 
            $table->string('customer_country'); 
            $table->string('customer_paid'); 
            $table->string('currency_text'); 
            $table->string('currency_text_position'); 
            $table->string('currency_symbol'); 
            $table->string('currency_symbol_position'); 
            $table->string('payment_method'); 
            $table->string('gateway_type'); 
            $table->string('payment_status'); 
            $table->string('order_status'); 
            $table->string('refund'); 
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
        Schema::dropIfExists('order_system');
    }
};
