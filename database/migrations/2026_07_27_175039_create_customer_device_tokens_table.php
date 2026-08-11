<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_device_tokens', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('account_id')->nullable()->index();
            $table->unsignedBigInteger('customer_id')->index();

            $table->string('platform', 30)->default('android')->index();
            $table->text('token');

            $table->string('device_name', 255)->nullable();
            $table->string('app_version', 50)->nullable();

            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('revoked_at')->nullable()->index();

            $table->timestamps();

            $table->unique(
                ['customer_id', 'token'],
                'customer_device_tokens_customer_token_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_device_tokens');
    }
};