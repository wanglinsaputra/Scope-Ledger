<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('plan', 16)->default('free')->after('locale');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->boolean('watermark_enabled')->default(true)->after('token');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_id', 64)->unique();
            $table->string('np_payment_id', 64)->nullable();
            $table->string('status', 24)->default('waiting');
            $table->string('currency', 10)->default('USDT');
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('watermark_enabled');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('plan');
        });
    }
};