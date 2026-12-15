<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';

    protected $fillable = [
        'nombre',
        'edicion',
        'fecha_apertura',
        'hora_apertura',
        'fecha_cierre',
        'hora_cierre',
        'activo',
        'usar_fechas_programadas',
        'mensaje_cierre',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'usar_fechas_programadas' => 'boolean',
        'fecha_apertura' => 'date',
        'fecha_cierre' => 'date',
    ];

    /**
     * Año base de origen del concurso para el cálculo correlativo de la edición romana
     * (2026 - 1971 = 55 -> LV; 2027 - 1971 = 56 -> LVI; etc.).
     */
    public const ANIO_BASE_EDICION = 1971;

    /**
     * Devuelve el año vigente automático según la fecha actual en Hermosillo (cambia el 1 de enero).
     */
    public static function anioActual(?\Carbon\Carbon $fecha = null): int
    {
        return ($fecha ?? \Carbon\Carbon::now('America/Hermosillo'))->year;
    }

    /**
     * Calcula el número entero de la edición según el año calendario.
     */
    public static function edicionNumero(?int $anio = null): int
    {
        $anio = $anio ?? self::anioActual();
        return max(1, $anio - self::ANIO_BASE_EDICION);
    }

    /**
     * Convierte un entero positivo a numeral romano.
     */
    public static function numeroARomano(int $numero): string
    {
        $mapa = [
            1000 => 'M', 900 => 'CM', 500 => 'D', 400 => 'CD',
            100 => 'C', 90 => 'XC', 50 => 'L', 40 => 'XL',
            10 => 'X', 9 => 'IX', 5 => 'V', 4 => 'IV', 1 => 'I',
        ];
        $resultado = '';
        foreach ($mapa as $valor => $simbolo) {
            while ($numero >= $valor) {
                $resultado .= $simbolo;
                $numero -= $valor;
            }
        }
        return $resultado ?: 'I';
    }

    /**
     * Devuelve la edición en números romanos calculada automáticamente desde la fecha actual.
     */
    public static function edicionRomana(?int $anio = null): string
    {
        return self::numeroARomano(self::edicionNumero($anio));
    }

    /**
     * Título oficial completo del concurso con edición romana automática.
     */
    public static function tituloOficial(?int $anio = null): string
    {
        return self::edicionRomana($anio) . ' Concurso Regional de Física y Matemáticas';
    }

    public function aperturaDateTime(): ?\Carbon\Carbon
    {
        if (!$this->fecha_apertura) {
            return null;
        }
        $hora = $this->hora_apertura ? substr($this->hora_apertura, 0, 5) . ':00' : '00:00:00';
        return \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $this->fecha_apertura->format('Y-m-d') . ' ' . $hora, 'America/Hermosillo');
    }

    public function cierreDateTime(): ?\Carbon\Carbon
    {
        if (!$this->fecha_cierre) {
            return null;
        }
        $hora = $this->hora_cierre ? substr($this->hora_cierre, 0, 5) . ':59' : '23:59:59';
        return \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $this->fecha_cierre->format('Y-m-d') . ' ' . $hora, 'America/Hermosillo');
    }

    /**
     * Determina si la convocatoria está abierta considerando el interruptor manual
     * y, si está habilitado, el rango programado de fechas y horas opcionales de apertura/cierre.
     */
    public function estaActiva(): bool
    {
        if (!$this->activo) {
            return false;
        }

        if ($this->usar_fechas_programadas) {
            $ahora = \Carbon\Carbon::now('America/Hermosillo');
            $apertura = $this->aperturaDateTime();
            $cierre = $this->cierreDateTime();

            if ($apertura && $ahora->lt($apertura)) {
                return false;
            }

            if ($cierre && $ahora->gt($cierre)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Motivo legible cuando la convocatoria está cerrada o programada por fecha/hora.
     */
    public function motivoEstado(): string
    {
        if (!$this->activo) {
            return 'Cerrada manualmente desde el panel';
        }

        if ($this->usar_fechas_programadas) {
            $ahora = \Carbon\Carbon::now('America/Hermosillo');
            $apertura = $this->aperturaDateTime();
            $cierre = $this->cierreDateTime();

            if ($apertura && $ahora->lt($apertura)) {
                $extraHora = $this->hora_apertura ? ' a las ' . substr($this->hora_apertura, 0, 5) . ' hrs' : '';
                return 'Programada para abrir el ' . $this->fecha_apertura->format('d/m/Y') . $extraHora;
            }
            if ($cierre && $ahora->gt($cierre)) {
                $extraHora = $this->hora_cierre ? ' a las ' . substr($this->hora_cierre, 0, 5) . ' hrs' : '';
                return 'Cerrada automáticamente el ' . $this->fecha_cierre->format('d/m/Y') . $extraHora;
            }
            return 'Abierta según programación de fechas';
        }

        return 'Abierta manualmente';
    }
}
