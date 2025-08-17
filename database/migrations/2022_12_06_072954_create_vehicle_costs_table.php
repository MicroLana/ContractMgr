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
        Schema::create('vehicle_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_loan_id')->constrained();
            $table->string('title');
            $table->string('currency')->nullable();
            $table->decimal('currency_rate')->nullable();
            $table->decimal('zw_amount')->nullable();
            $table->decimal('usd_amount')->nullable();
            $table->date('cost_date');
            $table->string('status')->default('pending');
            $table->boolean('active')->default(true);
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
        Schema::dropIfExists('vehicle_costs');
    }
};
