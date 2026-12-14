<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRolEnumInRevisoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE revisores MODIFY rol ENUM('Revisor','Visualizador','Administrador','Credencializacion') NOT NULL DEFAULT 'Revisor'");

        // Asegurar que la cuenta principal admin@unison.mx tenga rol Administrador
        DB::table('revisores')
            ->where('correo', 'admin@unison.mx')
            ->update(['rol' => 'Administrador']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('revisores')
            ->where('rol', 'Credencializacion')
            ->update(['rol' => 'Visualizador']);

        DB::statement("ALTER TABLE revisores MODIFY rol ENUM('Revisor','Visualizador','Administrador') NOT NULL DEFAULT 'Revisor'");
    }
}
