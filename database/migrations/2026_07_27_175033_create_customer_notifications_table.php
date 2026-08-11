<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_notifications', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('account_id')->nullable()->index();
            $table->unsignedBigInteger('customer_id')->index();

            $table->string('type', 50)->default('INFO')->index();

            $table->string('title', 255);
            $table->text('message');

            $table->string('reference_type', 50)->nullable()->index();
            $table->unsignedBigInteger('reference_id')->nullable()->index();

            $table->string('action_url', 500)->nullable();

            $table->json('data')->nullable();

            $table->timestamp('read_at')->nullable()->index();

            $table->timestamps();

            $table->index(
                ['customer_id', 'read_at', 'created_at'],
                'customer_notifications_customer_read_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_notifications');
    }
};