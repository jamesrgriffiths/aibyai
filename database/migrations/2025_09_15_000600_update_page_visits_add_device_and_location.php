<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_visits', function (Blueprint $table) {
            $table->string('device_type', 20)->nullable()->after('user_agent');
            $table->string('os', 50)->nullable()->after('device_type');
            $table->string('browser', 50)->nullable()->after('os');
            $table->string('country', 2)->nullable()->after('browser');
            $table->string('region', 100)->nullable()->after('country');
            $table->string('city', 100)->nullable()->after('region');
            $table->decimal('latitude', 10, 7)->nullable()->after('city');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('page_visits', function (Blueprint $table) {
            $table->dropColumn(['device_type','os','browser','country','region','city','latitude','longitude']);
        });
    }
};


