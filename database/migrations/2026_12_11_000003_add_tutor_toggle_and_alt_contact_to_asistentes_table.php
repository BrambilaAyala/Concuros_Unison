<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTutorToggleAndAltContactToAsistentesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('asistentes', function (Blueprint $table) {
            $table->string('escuela_cct', 25)->nullable()->after('escuela_origen');
            $table->boolean('tiene_asesor')->default(true)->after('telefono');
            $table->string('telefono_alternativo', 30)->nullable()->after('tiene_asesor');
            $table->string('correo_alternativo', 120)->nullable()->after('telefono_alternativo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('asistentes', function (Blueprint $table) {
            $table->dropColumn(['escuela_cct', 'tiene_asesor', 'telefono_alternativo', 'correo_alternativo']);
        });
    }
}
