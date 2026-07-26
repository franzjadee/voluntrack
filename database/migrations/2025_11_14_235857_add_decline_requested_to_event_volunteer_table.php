<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('event_volunteer', function (Blueprint $table) {
        $table->boolean('decline_requested')->default(false)->after('attended');
        $table->boolean('request_confirmed')->default(false)->after('decline_requested');
    });
}

public function down()
{
    Schema::table('event_volunteer', function (Blueprint $table) {
        $table->dropColumn(['decline_requested', 'request_confirmed']);
    });
}

};
