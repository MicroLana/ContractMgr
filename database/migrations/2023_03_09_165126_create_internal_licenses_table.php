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
        Schema::create('internal_licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('name');
            $table->string('slug');
            $table->string('model');
            $table->boolean('amount')->nullable();
            $table->integer('total');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('comment')->nullable();
            $table->string('status')->default('active');
            $table->date('renewal_date')->nullable();
            $table->boolean('archive')->default(false);
            $table->text('description')->nullable();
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
        Schema::dropIfExists('internal_licenses');
    }
};
