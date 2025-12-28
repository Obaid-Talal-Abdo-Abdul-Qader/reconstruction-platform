<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // أضف الحقول المفقودة مع التحقق أولاً
        if (!Schema::hasColumn('donations', 'amount')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->decimal('amount', 10, 2)->default(0)->after('id');
            });
        }

        if (!Schema::hasColumn('donations', 'status')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->string('status')->default('pending')->after('amount');
            });
        }
    }

    public function down()
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn(['amount', 'status']);
        });
    }
};
