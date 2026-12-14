@extends('layouts.app_admin')

@section('content')
    @php
        $usuarioActual = auth('revisor')->user();
        $esAdmin = $usuarioActual && $usuarioActual->esAdministrador();
        $esCredencializacion = $usuarioActual && $usuarioActual->esCredencializacion();

        $inscritosFiltrados = $asistentesInscritos->filter(function($a) {
            if (!empty($a->folio)) return true;
            return $a->documentos && $a->documentos->validaciones->isNotEmpty() && $a->documentos->validaciones->last()->estado === 'Aprobado';
        });
    @endphp

    <!-- Content Header -->
    <div class="content-header no-print">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-sm-7">
                    <h1 class="m-0 text-dark font-weight-bold">
                        <i class="fas fa-id-card text-success mr-2"></i> Padrón Oficial de Alumnos Inscritos
                    </h1>
                    <p class="text-muted mb-0">Listado de aspirantes con documentación aprobada y número de folio oficial asignado para el concurso</p>
                </div>
                <div class="col-sm-5 text-right mt-2 mt-sm-0">
                    <button class="btn btn-outline-dark font-weight-bold mr-1" onclick="window.print()">
                        <i class="fas fa-print mr-1"></i> Imprimir Lista
                    </button>
                    @if(!$esCredencializacion)
                        <a href="{{ route('revisores.crear-asistente') }}" class="btn btn-success font-weight-bold shadow-sm">
                            <i class="fas fa-user-plus mr-1"></i> + Inscripción Manual
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Encabezado exclusivo para impresión -->
    <div class="d-none d-print-block mb-3 text-center">
        <h4 class="font-weight-bold mb-1">Universidad de Sonora • Concurso Regional de Física y Matemáticas</h4>
        <h5 class="mb-1">Lista Oficial de Participantes Inscritos con Folio</h5>
        <small class="text-muted">Total en listado: <span id="printTotalCount">{{ $inscritosFiltrados->count() }}</span> participante(s)</small>
        <hr class="mt-2 mb-2">
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            @if (session('notification'))
                <div class="alert alert-success alert-dismissible fade show elevation-1 mb-3 no-print" role="alert">
                    <h5><i class="icon fas fa-check-circle"></i> ¡Operación Exitosa!</h5>
                    <p class="mb-0" style="font-size: 1rem;">{{ session('notification') }}</p>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <!-- Sección de Filtrado Avanzado (Contraíble 1.0 + Coincidencia Exacta 2.0) -->
            <div class="card card-outline card-primary elevation-1 mb-3 no-print" id="cardFiltrosInscritos">
                <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center flex-wrap">
                    <h3 class="card-title font-weight-bold text-dark mb-0" style="font-size: 1rem;">
                        <i class="fas fa-filter text-primary mr-1"></i> Filtros de Búsqueda
                    </h3>
                    <div class="ml-auto d-flex align-items-center flex-wrap">
                        <span class="badge badge-success px-3 py-2 font-weight-bold mr-2" style="font-size: 0.9rem;">
                            Mostrando <span id="contadorFiltrados">{{ $inscritosFiltrados->count() }}</span> de <span id="contadorTotal">{{ $inscritosFiltrados->count() }}</span> participantes
                        </span>
                        <button type="button" class="btn btn-outline-secondary btn-xs mr-1" onclick="limpiarFiltrosInscritos()">
                            <i class="fas fa-eraser mr-1"></i> Limpiar filtros
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-xs" data-card-widget="collapse" title="Contraer / Expandir filtros">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body py-3">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="small font-weight-bold text-muted mb-1">Buscar por Nombre, Folio, CURP o Correo</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light"><i class="fas fa-search text-muted"></i></span>
                                </div>
                                <input type="text" id="filtroTexto" class="form-control" placeholder="Escribe para buscar..." onkeyup="aplicarFiltrosInscritos()">
                            </div>
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold text-muted mb-1">Escuela de Procedencia</label>
                            <select id="filtroEscuela" class="form-control form-control-sm" onchange="aplicarFiltrosInscritos()">
                                <option value="">Todas las escuelas</option>
                                @foreach($escuelasDisponibles as $esc)
                                    <option value="{{ mb_strtolower($esc) }}">{{ \Illuminate\Support\Str::limit($esc, 55) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 mb-2">
                            <label class="small font-weight-bold text-muted mb-1">Tutor / Asesor</label>
                            <select id="filtroAsesor" class="form-control form-control-sm" onchange="aplicarFiltrosInscritos()">
                                <option value="">Todos</option>
                                <option value="1">Con Tutor / Asesor</option>
                                <option value="0">Sin Tutor (Contacto Alt.)</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold text-muted mb-1">Filtrar por Concurso(s)</label>
                            <div class="border rounded p-2 bg-light" style="max-height: 92px; overflow-y: auto;">
                                @foreach($concursos as $c)
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input filtro-concurso-chk" id="fc_{{ $c->id }}" value="{{ $c->id }}" onchange="aplicarFiltrosInscritos()">
                                        <label class="custom-control-label small font-weight-bold text-dark" for="fc_{{ $c->id }}" title="{{ $c->nombre }}">
                                            {{ $c->nombreCorto() }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                Coincidencia exacta con los concursos marcados.
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-success card-outline elevation-1">
                <div class="card-header border-0 bg-white no-print">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <h3 class="card-title font-weight-bold text-dark" style="font-size: 1.1rem;">
                                Directorio de Participantes Acreditados
                                <span class="badge badge-success ml-2 font-weight-bold px-2 py-1" id="badgeTotalTabla" style="font-size: 0.9rem;">
                                    {{ $inscritosFiltrados->count() }} inscritos
                                </span>
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped mb-0" id="tablaInscritos">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 145px;">Folio Oficial</th>
                                <th>Nombre del Alumno</th>
                                <th>Escuela de Procedencia</th>
                                <th style="width: 210px;">Concursos Acreditados</th>
                                <th class="text-center no-print" style="width: 190px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inscritosFiltrados as $asistenteInscrito)
                                @php
                                    $arrayConcursos = [];
                                    $concursosIds = [];
                                    foreach ($asistenteInscrito->concursos as $c) {
                                        $arrayConcursos[] = $c->nombre;
                                        $concursosIds[] = $c->id;
                                    }
                                    $concursosStr = implode(", ", $arrayConcursos);
                                    $concursosIds = array_values(array_unique($concursosIds));
                                    sort($concursosIds);
                                    $concursosIdsStr = implode(",", $concursosIds);
                                    $tieneAsesorFlag = ($asistenteInscrito->tiene_asesor && $asistenteInscrito->asesor) ? '1' : '0';
                                @endphp
                                <tr class="fila-inscrito"
                                    data-texto="{{ mb_strtolower(trim($asistenteInscrito->folio . ' ' . $asistenteInscrito->nombre . ' ' . $asistenteInscrito->apellido_paterno . ' ' . $asistenteInscrito->apellido_materno . ' ' . $asistenteInscrito->curp . ' ' . $asistenteInscrito->correo_electronico . ' ' . $concursosStr)) }}"
                                    data-escuela="{{ mb_strtolower($asistenteInscrito->escuela_origen ?? '') }}"
                                    data-concursos="{{ $concursosIdsStr }}"
                                    data-asesor="{{ $tieneAsesorFlag }}">
                                    <td class="align-middle" style="white-space: nowrap;">
                                        <span class="badge badge-primary px-2 py-1 font-weight-bold print-plain-badge" style="font-size: 0.9rem; letter-spacing: 0.4px;">
                                            <i class="fas fa-certificate mr-1 text-warning no-print"></i>
                                            {{ $asistenteInscrito->folio ?? 'Pendiente' }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                            {{ $asistenteInscrito->nombre }} {{ $asistenteInscrito->apellido_paterno }} {{ $asistenteInscrito->apellido_materno }}
                                        </div>
                                        <small class="text-muted d-block no-print">
                                            <i class="fas fa-envelope mr-1"></i>{{ $asistenteInscrito->correo_electronico }} • CURP: {{ $asistenteInscrito->curp ?? 'N/D' }}
                                        </small>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-dark" style="font-size: 0.9rem;">{{ $asistenteInscrito->escuela_origen ?? 'No especificada' }}</span>
                                    </td>
                                    <td class="align-middle">
                                        @forelse ($asistenteInscrito->concursos as $c)
                                            <span class="badge badge-info px-2 py-1 mr-1 mb-1 print-plain-badge" style="font-size: 0.76rem;" title="{{ $c->nombre }}">
                                                {{ $c->nombreCorto() }}
                                            </span>
                                        @empty
                                            <span class="badge badge-secondary">Sin concursos</span>
                                        @endforelse
                                    </td>
                                    <td class="align-middle text-center no-print" style="white-space: nowrap;">
                                        <button value="{{ $asistenteInscrito->id }}" type="button" class="btn btn-info btn-sm font-weight-bold shadow-sm botonInfo" data-toggle="modal" data-target="#staticBackdrop" title="Ver ficha completa">
                                            <i class="fas fa-eye mr-1"></i> Ficha
                                        </button>
                                        <a href="{{ route('revisores.credencial', $asistenteInscrito->id) }}" target="_blank" class="btn btn-outline-success btn-sm font-weight-bold" title="Vista previa de Identificación de Pase de Examen">
                                            <i class="fas fa-id-badge"></i>
                                        </a>
                                        @if($esAdmin)
                                            <a href="{{ route('revisores.editar-asistente', $asistenteInscrito->id) }}" class="btn btn-outline-primary btn-sm font-weight-bold" title="Editar inscripción del participante">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr id="filaVaciaDefault">
                                    <td colspan="5" class="text-center py-5">
                                        <div class="my-4">
                                            <i class="fas fa-id-card text-muted" style="font-size: 3.5rem;"></i>
                                            <h4 class="font-weight-bold text-dark mt-3">Aún no hay participantes inscritos</h4>
                                            <p class="text-muted mb-3">Revisa las solicitudes en la bandeja de espera para aprobar y asignar folios oficiales.</p>
                                            @if(!$esCredencializacion)
                                                <a href="{{ route('revisores.lista-espera') }}" class="btn btn-warning btn-sm font-weight-bold">
                                                    <i class="fas fa-clock mr-1"></i> Ir a Bandeja de Espera
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detalle del Alumno -->
    <div class="modal fade no-print" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold" id="staticBackdropLabel">
                        <i class="fas fa-user-graduate mr-2"></i> Expediente del Participante
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4" id="modalBody">
                    <div class="row">
                        <div class="col-md-7 border-right">
                            <h6 class="font-weight-bold text-primary border-bottom pb-2 mb-3">Datos Personales y Escolares</h6>
                            
                            <div class="form-group mb-2">
                                <label class="text-muted small mb-0">Nombre Completo:</label>
                                <div id="divNombre" class="font-weight-bold text-dark" style="font-size: 1.05rem;"></div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6">
                                    <label class="text-muted small mb-0" id="curp">CURP:</label>
                                    <div id="divCurp" class="font-weight-bold text-dark"></div>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small mb-0" id="fNacimiento">Nacimiento:</label>
                                    <div id="divNacimiento" class="font-weight-bold text-dark"></div>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6">
                                    <label class="text-muted small mb-0" id="correo">Correo Electrónico:</label>
                                    <div id="divCorreo" class="text-dark"></div>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small mb-0" id="telefono">Teléfono:</label>
                                    <div id="divTelefono" class="text-dark"></div>
                                </div>
                            </div>

                            <div class="form-group mb-2">
                                <label class="text-muted small mb-0" id="escuela">Escuela de Origen:</label>
                                <div id="divEscuela" class="font-weight-bold text-dark"></div>
                            </div>

                            <div class="form-group mb-2">
                                <label class="text-muted small mb-0" id="concursos">Concursos Inscrito:</label>
                                <div id="divConcursos" class="mt-1"></div>
                            </div>

                            <div id="seccionAsesor" class="mt-2 pt-2 border-top" style="display:none;">
                                <label id="lblAsesorTitulo" class="text-muted small text-uppercase font-weight-bold mb-1">
                                    <i class="fas fa-chalkboard-teacher mr-1 text-primary"></i> Maestro Asesor / Tutor:
                                </label>
                                <div class="small p-2 bg-light rounded border">
                                    <span id="divAsesorNombre" class="font-weight-bold text-dark d-block"></span>
                                    <span id="divAsesorContacto" class="text-muted d-block"></span>
                                </div>
                            </div>

                            <div class="row mt-3 pt-2 border-top">
                                <div class="col-6">
                                    <label class="text-muted small mb-0">Folio Oficial Asignado:</label>
                                    <div id="divFolio" class="h5 font-weight-bold text-primary mb-0"></div>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small mb-0">Estatus del Registro:</label>
                                    <div id="divEstatus" class="mt-1"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <h6 class="font-weight-bold text-primary border-bottom pb-2 mb-3">Documentos Adjuntos</h6>
                            
                            <div class="mb-3 text-center">
                                <label class="text-muted small d-block mb-1" id="identificacion">Fotografía para Credencial:</label>
                                <div id="divImgAsistente" class="border rounded p-1 bg-light d-inline-block" style="max-width: 140px;"></div>
                            </div>

                            <div class="text-center">
                                <label class="text-muted small d-block mb-1" id="constancia">Constancia o Credencial Escolar:</label>
                                <div id="divImgAsistenteConstancia" class="border rounded p-1 bg-light d-inline-block" style="max-width: 220px; max-height: 180px; overflow: hidden;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm font-weight-bold" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cerrar Ficha
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    @media print {
        .main-header, .main-sidebar, .main-footer, .no-print {
            display: none !important;
        }
        .content-wrapper {
            margin-left: 0 !important;
            background: #fff !important;
            padding: 0 !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .table-responsive {
            overflow: visible !important;
        }
        .print-plain-badge {
            background: transparent !important;
            color: #000 !important;
            border: 1px solid #999 !important;
            padding: 2px 5px !important;
        }
        table th, table td {
            font-size: 11px !important;
            padding: 5px 6px !important;
            color: #000 !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function aplicarFiltrosInscritos() {
        var texto = (document.getElementById('filtroTexto').value || '').toLowerCase().trim();
        var escuela = (document.getElementById('filtroEscuela').value || '').toLowerCase().trim();
        var asesor = document.getElementById('filtroAsesor').value;
        var concursosSel = Array.from(document.querySelectorAll('.filtro-concurso-chk:checked')).map(function(cb) {
            return cb.value;
        }).sort();

        var filas = document.querySelectorAll('#tablaInscritos tbody tr.fila-inscrito');
        var visibles = 0;

        filas.forEach(function(tr) {
            var dTexto = tr.getAttribute('data-texto') || '';
            var dEscuela = tr.getAttribute('data-escuela') || '';
            var dConcursos = (tr.getAttribute('data-concursos') || '').split(',').filter(Boolean).sort();
            var dAsesor = tr.getAttribute('data-asesor') || '';

            var matchTexto = !texto || dTexto.indexOf(texto) !== -1;
            var matchEscuela = !escuela || dEscuela === escuela;
            var matchAsesor = !asesor || dAsesor === asesor;
            var matchConcurso = concursosSel.length === 0 || (
                dConcursos.length === concursosSel.length &&
                concursosSel.every(function(cid, idx) {
                    return dConcursos[idx] === cid;
                })
            );

            if (matchTexto && matchEscuela && matchAsesor && matchConcurso) {
                tr.style.display = '';
                visibles++;
            } else {
                tr.style.display = 'none';
            }
        });

        document.getElementById('contadorFiltrados').textContent = visibles;
        document.getElementById('badgeTotalTabla').textContent = visibles + ' inscritos';
        var printCount = document.getElementById('printTotalCount');
        if (printCount) printCount.textContent = visibles;
    }

    function limpiarFiltrosInscritos() {
        document.getElementById('filtroTexto').value = '';
        document.getElementById('filtroEscuela').value = '';
        document.getElementById('filtroAsesor').value = '';
        document.querySelectorAll('.filtro-concurso-chk').forEach(function(cb) {
            cb.checked = false;
        });
        aplicarFiltrosInscritos();
    }
</script>
@endpush
