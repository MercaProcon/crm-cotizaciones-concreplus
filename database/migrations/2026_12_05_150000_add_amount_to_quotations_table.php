<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->decimal('amount', 12, 2)->nullable()->after('quote_number');
        });

        Schema::table('follow_ups', function (Blueprint $table) {
            $table->decimal('amount', 12, 2)->nullable()->after('quote_number');
        });
    }

    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->dropColumn('amount');
        });

        Schema::table('follow_ups', function (Blueprint $table) {
            $table->dropColumn('amount');
        });
    }
};
