@extends('layouts.app_admin')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-8">
                    <h1 class="m-0 text-dark font-weight-bold">
                        <i class="fas fa-user-edit text-primary mr-2"></i> Editar Inscripción del Participante
                    </h1>
                    <p class="text-muted mb-0">Actualización administrativa de datos escolares, concursos, tutor y folio oficial.</p>
                </div>
                <div class="col-sm-4 text-right">
                    <a href="{{ route('revisores.lista-inscritos') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Volver a Inscritos con Folio
                    </a>
                </div>
            </div>
            <hr class="mt-2 mb-3">
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h5><i class="icon fas fa-ban"></i> Por favor corrige los siguientes errores:</h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card card-primary card-outline elevation-2">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-id-card mr-1 text-primary"></i>
                        {{ $asistente->nombre }} {{ $asistente->apellido_paterno }} {{ $asistente->apellido_materno }}
                    </h3>
                    <span class="badge badge-primary px-3 py-1" style="font-size: 0.9rem;">
                        Folio actual: {{ $asistente->folio ?? 'Sin folio' }}
                    </span>
                </div>

                <form action="{{ route('revisores.actualizar-asistente', $asistente->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <h5 class="text-primary font-weight-bold mb-3 border-bottom pb-2">
                            1. Datos del Participante
                        </h5>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="nombre">Nombre(s) <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $asistente->nombre) }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="apellido_paterno">Apellido Paterno <span class="text-danger">*</span></label>
                                <input type="text" name="apellido_paterno" id="apellido_paterno" class="form-control" value="{{ old('apellido_paterno', $asistente->apellido_paterno) }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="apellido_materno">Apellido Materno</label>
                                <input type="text" name="apellido_materno" id="apellido_materno" class="form-control" value="{{ old('apellido_materno', $asistente->apellido_materno) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label for="curp">CURP <span class="text-danger">*</span></label>
                                <input type="text" name="curp" id="curp" class="form-control text-uppercase font-weight-bold" value="{{ old('curp', $asistente->curp) }}" maxlength="18" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento', $asistente->fecha_nacimiento) }}">
                            </div>
                            <div class="col-md-3 form-group">
                                <label for="telefono">Teléfono de Contacto</label>
                                <input type="text" name="telefono" id="telefono" class="form-control" value="{{ old('telefono', $asistente->telefono) }}">
                            </div>
                            <div class="col-md-3 form-group">
                                <label for="correo_electronico">Correo Electrónico <span class="text-danger">*</span></label>
                                <input type="email" name="correo_electronico" id="correo_electronico" class="form-control" value="{{ old('correo_electronico', $asistente->correo_electronico) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label>Escuela / Preparatoria de Procedencia <span class="text-danger">*</span></label>
                                @include('includes.school_selector', [
                                    'fieldName' => 'escuela_origen',
                                    'cctFieldName' => 'escuela_cct',
                                    'selectedSchool' => $asistente->escuela_origen,
                                    'selectedCct' => $asistente->escuela_cct,
                                    'selectorUid' => 'editar_escuela',
                                    'isRequired' => true,
                                ])
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="folio">Número de Folio Oficial</label>
                                <input type="text" name="folio" id="folio" class="form-control font-weight-bold text-primary" value="{{ old('folio', $asistente->folio) }}">
                                <div class="custom-control custom-checkbox mt-2">
                                    <input type="checkbox" class="custom-control-input" id="recalcular_folio" name="recalcular_folio" value="1">
                                    <label class="custom-control-label small text-muted" for="recalcular_folio">
                                        Recalcular dígitos de concursos en el folio si cambiaron los concursos
                                    </label>
                                </div>
                            </div>
                        </div>

                        <h5 class="text-primary font-weight-bold mt-4 mb-3 border-bottom pb-2">
                            2. Concursos Acreditados <span class="text-danger">*</span>
                        </h5>

                        <div class="form-group bg-light p-3 rounded border">
                            <div class="row">
                                @foreach($concursos as $c)
                                    <div class="col-md-4">
                                        <div class="custom-control custom-checkbox my-1">
                                            <input class="custom-control-input" type="checkbox" id="edit_concurso_{{ $c->id }}" name="concursos[]" value="{{ $c->id }}"
                                                {{ in_array($c->id, old('concursos', $concursosIds)) ? 'checked' : '' }}>
                                            <label for="edit_concurso_{{ $c->id }}" class="custom-control-label font-weight-bold text-dark">
                                                {{ $c->nombre }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <h5 class="text-primary font-weight-bold mt-4 mb-3 border-bottom pb-2">
                            3. Maestro Asesor / Tutor Escolar o Contacto Alternativo
                        </h5>

                        @php
                            $tieneAsesorEdit = old('tiene_asesor', ($asistente->tiene_asesor && $asistente->asesor) ? '1' : ($asistente->tiene_asesor ? '1' : '0'));
                        @endphp

                        <div class="form-group bg-light p-3 rounded border mb-3">
                            <label class="font-weight-bold text-dark d-block mb-2">¿El participante cuenta con Maestro Asesor / Tutor?</label>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="edit_tiene_asesor_si" name="tiene_asesor" value="1" class="custom-control-input" {{ $tieneAsesorEdit == '1' ? 'checked' : '' }} onchange="toggleAsesorEdit()">
                                <label class="custom-control-label font-weight-bold text-success" for="edit_tiene_asesor_si">Sí cuenta con Tutor / Asesor</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="edit_tiene_asesor_no" name="tiene_asesor" value="0" class="custom-control-input" {{ $tieneAsesorEdit == '0' ? 'checked' : '' }} onchange="toggleAsesorEdit()">
                                <label class="custom-control-label font-weight-bold text-secondary" for="edit_tiene_asesor_no">No cuenta con Tutor (Contacto alternativo)</label>
                            </div>
                        </div>

                        <div id="bloque_asesor_si_edit" style="display: {{ $tieneAsesorEdit == '1' ? 'block' : 'none' }};">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="asesor_nombre">Nombre(s) del Asesor</label>
                                    <input type="text" name="asesor_nombre" id="asesor_nombre" class="form-control" value="{{ old('asesor_nombre', optional($asistente->asesor)->nombre) }}">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="asesor_apellido_paterno">Apellido Paterno</label>
                                    <input type="text" name="asesor_apellido_paterno" id="asesor_apellido_paterno" class="form-control" value="{{ old('asesor_apellido_paterno', optional($asistente->asesor)->apellido_paterno) }}">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="asesor_apellido_materno">Apellido Materno</label>
                                    <input type="text" name="asesor_apellido_materno" id="asesor_apellido_materno" class="form-control" value="{{ old('asesor_apellido_materno', optional($asistente->asesor)->apellido_materno) }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="asesor_correo">Correo del Asesor</label>
                                    <input type="email" name="asesor_correo" id="asesor_correo" class="form-control" value="{{ old('asesor_correo', optional($asistente->asesor)->correo_electronico) }}">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="asesor_telefono">Teléfono del Asesor</label>
                                    <input type="text" name="asesor_telefono" id="asesor_telefono" class="form-control" value="{{ old('asesor_telefono', optional($asistente->asesor)->telefono) }}">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="asesor_escuela">Escuela del Asesor</label>
                                    <input type="text" name="asesor_escuela" id="asesor_escuela" class="form-control" value="{{ old('asesor_escuela', optional($asistente->asesor)->escuela_origen) }}">
                                </div>
                            </div>
                        </div>

                        <div id="bloque_asesor_no_edit" style="display: {{ $tieneAsesorEdit == '0' ? 'block' : 'none' }};">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="telefono_alternativo">Segundo Teléfono o Teléfono de la Escuela</label>
                                    <input type="text" name="telefono_alternativo" id="telefono_alternativo" class="form-control" value="{{ old('telefono_alternativo', $asistente->telefono_alternativo) }}" placeholder="Teléfono de emergencia o escuela">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="correo_alternativo">Otro Correo Electrónico de Contacto</label>
                                    <input type="email" name="correo_alternativo" id="correo_alternativo" class="form-control" value="{{ old('correo_alternativo', $asistente->correo_alternativo) }}" placeholder="correo.alternativo@ejemplo.com">
                                </div>
                            </div>
                        </div>

                        <h5 class="text-primary font-weight-bold mt-4 mb-3 border-bottom pb-2">
                            4. Reemplazar Documentos (Opcional)
                        </h5>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="foto">Nueva Fotografía (JPG o PNG)</label>
                                <input type="file" name="foto" id="foto" class="form-control-file border p-2 rounded bg-white" accept="image/png, image/jpeg, image/jpg">
                                @if(optional($asistente->documentos)->foto_asistente)
                                    <small class="text-muted d-block mt-1">Actual: <code>{{ $asistente->documentos->foto_asistente }}</code></small>
                                @endif
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="constancia">Nueva Constancia / Credencial Escolar (JPG o PNG)</label>
                                <input type="file" name="constancia" id="constancia" class="form-control-file border p-2 rounded bg-white" accept="image/png, image/jpeg, image/jpg">
                                @if(optional($asistente->documentos)->constancia_escuela)
                                    <small class="text-muted d-block mt-1">Actual: <code>{{ $asistente->documentos->constancia_escuela }}</code></small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light text-right">
                        <a href="{{ route('revisores.lista-inscritos') }}" class="btn btn-secondary mr-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary btn-lg font-weight-bold px-4 shadow">
                            <i class="fas fa-save mr-1"></i> Guardar Cambios de Inscripción
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleAsesorEdit() {
        var si = document.getElementById('edit_tiene_asesor_si').checked;
        document.getElementById('bloque_asesor_si_edit').style.display = si ? 'block' : 'none';
        document.getElementById('bloque_asesor_no_edit').style.display = si ? 'none' : 'block';
    }
</script>
@endpush
