<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0241_record', function (Blueprint $table) {
            $table->id();
            $table->string('budget_name');
            $table->string('period_label');
            $table->decimal('planned_amt', 12, 2)->default(0);
            $table->string('reference_code');
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->dateTime('window_end')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0241_record');
    }
};
