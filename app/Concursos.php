<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Concursos extends Model
{
    public function asistentes(){
        return $this->belongsToMany('App\Asistente', 'asistente_concurso','id_concurso','id_asistente');
    }

    /**
     * Devuelve una etiqueta corta para tablas administrativas evitando desbordamiento horizontal.
     */
    public function nombreCorto(): string
    {
        return self::abreviar($this->nombre);
    }

    /**
     * Mapeo uniforme de nombres largos de concursos a etiquetas compactas.
     */
    public static function abreviar(?string $nombre): string
    {
        $nombre = trim((string) $nombre);
        if (stripos($nombre, 'Regional de Física') !== false) {
            return 'Física (CRF)';
        }
        if (stripos($nombre, 'Regional de Matemáticas') !== false) {
            return 'Matemáticas (CRM)';
        }
        if (stripos($nombre, 'Preselectivo') !== false || stripos($nombre, 'Olimpiada') !== false) {
            return 'Preselectivo ONF';
        }
        return \Illuminate\Support\Str::limit($nombre, 20);
    }
}
