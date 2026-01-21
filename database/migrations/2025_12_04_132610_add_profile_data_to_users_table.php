<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->json('profile_data')->nullable()->after('email');
        $table->string('kyc_status')->default('pending')->after('profile_data');
        $table->string('rejection_reason')->nullable()->after('kyc_status');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['profile_data','kyc_status','rejection_reason']);
    });
}

};
