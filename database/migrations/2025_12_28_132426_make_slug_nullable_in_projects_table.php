<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // جعل slug غير فريد أولاً إذا كان فريداً
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
        });

        // تغيير slug ليكون nullable
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->change();
        });

        // يمكننا جعله فريداً مرة أخرى بعد أن نملأ القيم
        // Schema::table('projects', function (Blueprint $table) {
        //     $table->unique('slug');
        // });
    }

    public function down()
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
            $table->unique('slug');
        });
    }
};
