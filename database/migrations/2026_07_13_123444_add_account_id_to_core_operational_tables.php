<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | CUSTOMER SERVICES
        |--------------------------------------------------------------------------
        */

        if (
            Schema::hasTable('customer_services')
            && !Schema::hasColumn('customer_services', 'account_id')
        ) {
            Schema::table('customer_services', function (Blueprint $table) {
                $table->foreignId('account_id')
                    ->nullable()
                    ->constrained('accounts')
                    ->restrictOnDelete();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | INVOICES
        |--------------------------------------------------------------------------
        */

        if (
            Schema::hasTable('invoices')
            && !Schema::hasColumn('invoices', 'account_id')
        ) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->foreignId('account_id')
                    ->nullable()
                    ->constrained('accounts')
                    ->restrictOnDelete();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        if (
            Schema::hasTable('transactions')
            && !Schema::hasColumn('transactions', 'account_id')
        ) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->foreignId('account_id')
                    ->nullable()
                    ->constrained('accounts')
                    ->restrictOnDelete();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | TICKETS
        |--------------------------------------------------------------------------
        */

        if (
            Schema::hasTable('tickets')
            && !Schema::hasColumn('tickets', 'account_id')
        ) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->foreignId('account_id')
                    ->nullable()
                    ->constrained('accounts')
                    ->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('tickets')
            && Schema::hasColumn('tickets', 'account_id')
        ) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->dropConstrainedForeignId('account_id');
            });
        }

        if (
            Schema::hasTable('transactions')
            && Schema::hasColumn('transactions', 'account_id')
        ) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropConstrainedForeignId('account_id');
            });
        }

        if (
            Schema::hasTable('invoices')
            && Schema::hasColumn('invoices', 'account_id')
        ) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropConstrainedForeignId('account_id');
            });
        }

        if (
            Schema::hasTable('customer_services')
            && Schema::hasColumn('customer_services', 'account_id')
        ) {
            Schema::table('customer_services', function (Blueprint $table) {
                $table->dropConstrainedForeignId('account_id');
            });
        }
    }
};