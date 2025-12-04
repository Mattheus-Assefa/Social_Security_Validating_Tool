<?php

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
        Schema::create('s_v_n_r_s', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('Social_Security_Number')->default('');
            $table->string('Birthday')->default('');
            $table->boolean('Validation')->default(false);
            $table->string('timestamp')->default('');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
