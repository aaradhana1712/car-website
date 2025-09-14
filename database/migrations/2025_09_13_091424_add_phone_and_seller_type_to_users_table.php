<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone')->after('email')->nullable();
            });
        }
        if (!Schema::hasColumn('users', 'seller_type')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('seller_type')->after('phone')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'seller_type']);
        });
    }
};