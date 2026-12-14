@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white font-weight-bold text-primary">
                    <i class="fas fa-clipboard-list mr-1"></i> Formulario de Inscripción al Concurso
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" id="form_edit_asistente" action="{{route('asistentes.update', Auth::user()->id)}}" enctype="multipart/form-data">
                        @csrf
                        @method("PUT")

                        <div class="form-group row">
                            <label for="curp" class="col-md-4 col-form-label text-md-right">{{ __('CURP [MAYÚSCULAS]:') }} <span class="text-danger">*</span></label>
                            <div class="col-md-6">
                                <input id="curp" type="text" class="form-control text-uppercase @error('curp') is-invalid @enderror" name="curp" value="{{ old('curp', $asistente->curp) }}" required autocomplete="curp" pattern="^([A-Z][AEIOUX][A-Z]{2}\d{2}(?:0[1-9]|1[0-2])(?:0[1-9]|[12]\d|3[01])[HM](?:AS|B[CS]|C[CLMSH]|D[FG]|G[TR]|HG|JC|M[CNS]|N[ETL]|OC|PL|Q[TR]|S[PLR]|T[CSL]|VZ|YN|ZS)[B-DF-HJ-NP-TV-Z]{3}[A-Z\d])(\d)$" autofocus placeholder="CURP en mayúsculas">
                                @error('curp')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="fecha_nacimiento" class="col-md-4 col-form-label text-md-right">{{ __('Fecha de nacimiento:') }} <span class="text-danger">*</span></label>
                            <div class="col-md-6">
                                <input id="fecha_nacimiento" type="date" class="form-control @error('fecha_nacimiento') is-invalid @enderror" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $asistente->fecha_nacimiento) }}" required autocomplete="fecha_nacimiento">
                                @error('fecha_nacimiento')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-4 col-form-label text-md-right">{{ __('Escuela:') }} <span class="text-danger">*</span></label>
                            <div class="col-md-6">
                                @include('includes.school_selector', [
                                    'fieldName' => 'escuela_origen',
                                    'cctFieldName' => 'escuela_cct',
                                    'selectedSchool' => $asistente->escuela_origen,
                                    'selectedCct' => $asistente->escuela_cct,
                                    'selectorUid' => 'inscripcion_escuela',
                                    'isRequired' => true,
                                ])
                                @error('escuela_origen')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="telefono" class="col-md-4 col-form-label text-md-right">{{ __('Teléfono personal:') }} <span class="text-danger">*</span></label>
                            <div class="col-md-6">
                                <input id="telefono" type="text" class="form-control @error('telefono') is-invalid @enderror" name="telefono" value="{{ old('telefono', $asistente->telefono) }}" required autocomplete="telefono" placeholder="Número telefónico de 10 dígitos" pattern="[0-9]{10}">
                                @error('telefono')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Sección 13.0: Opción ¿Cuenta con Tutor / Asesor? -->
                        @php
                            $tieneAsesorVal = old('tiene_asesor', '1');
                        @endphp
                        <div class="col-12 my-3">
                            <div class="card border-info shadow-sm">
                                <div class="card-header bg-light font-weight-bold text-dark py-2">
                                    <i class="fas fa-chalkboard-teacher mr-1 text-primary"></i> Maestro Asesor o Tutor Escolar
                                </div>
                                <div class="card-body py-3">
                                    <div class="form-group bg-white p-3 rounded border mb-3">
                                        <label class="font-weight-bold text-dark d-block mb-2">
                                            ¿Cuentas con un Maestro Asesor / Tutor Escolar para el concurso? <span class="text-danger">*</span>
                                        </label>
                                        <div class="custom-control custom-radio custom-control-inline mr-4">
                                            <input type="radio" id="tiene_asesor_si" name="tiene_asesor" value="1" class="custom-control-input" {{ $tieneAsesorVal == '1' ? 'checked' : '' }} onchange="actualizarModoTutor()">
                                            <label class="custom-control-label font-weight-bold text-success" for="tiene_asesor_si">
                                                Sí, tengo Maestro Asesor / Tutor
                                            </label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="tiene_asesor_no" name="tiene_asesor" value="0" class="custom-control-input" {{ $tieneAsesorVal == '0' ? 'checked' : '' }} onchange="actualizarModoTutor()">
                                            <label class="custom-control-label font-weight-bold text-secondary" for="tiene_asesor_no">
                                                No cuento con Tutor (proporcionar contacto alternativo)
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Bloque si SÍ tiene Tutor -->
                                    <div id="bloque_tutor_si" style="display: {{ $tieneAsesorVal == '1' ? 'block' : 'none' }};">
                                        <p class="text-muted small mb-3">Registra los datos del profesor o asesor escolar que te orienta en tu preparación para el concurso.</p>

                                        <div class="form-group row">
                                            <label for="asesor_nombre" class="col-md-4 col-form-label text-md-right">{{ __('Nombre(s) del Asesor:') }} <span class="text-danger">*</span></label>
                                            <div class="col-md-6">
                                                <input id="asesor_nombre" type="text" class="form-control campo-tutor-req @error('asesor_nombre') is-invalid @enderror" name="asesor_nombre" value="{{ old('asesor_nombre', optional(Auth::user()->asesor)->nombre) }}" placeholder="Nombre(s) del profesor asesor">
                                                @error('asesor_nombre')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="asesor_apellido_paterno" class="col-md-4 col-form-label text-md-right">{{ __('Apellido Paterno:') }} <span class="text-danger">*</span></label>
                                            <div class="col-md-6">
                                                <input id="asesor_apellido_paterno" type="text" class="form-control campo-tutor-req @error('asesor_apellido_paterno') is-invalid @enderror" name="asesor_apellido_paterno" value="{{ old('asesor_apellido_paterno', optional(Auth::user()->asesor)->apellido_paterno) }}" placeholder="Primer apellido del asesor">
                                                @error('asesor_apellido_paterno')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="asesor_apellido_materno" class="col-md-4 col-form-label text-md-right">{{ __('Apellido Materno:') }}</label>
                                            <div class="col-md-6">
                                                <input id="asesor_apellido_materno" type="text" class="form-control @error('asesor_apellido_materno') is-invalid @enderror" name="asesor_apellido_materno" value="{{ old('asesor_apellido_materno', optional(Auth::user()->asesor)->apellido_materno) }}" placeholder="Segundo apellido (opcional)">
                                                @error('asesor_apellido_materno')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="asesor_correo" class="col-md-4 col-form-label text-md-right">{{ __('Correo Electrónico:') }} <span class="text-danger">*</span></label>
                                            <div class="col-md-6">
                                                <input id="asesor_correo" type="email" class="form-control campo-tutor-req @error('asesor_correo') is-invalid @enderror" name="asesor_correo" value="{{ old('asesor_correo', optional(Auth::user()->asesor)->correo_electronico) }}" placeholder="correo.asesor@ejemplo.com">
                                                @error('asesor_correo')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="asesor_telefono" class="col-md-4 col-form-label text-md-right">{{ __('Teléfono del Asesor:') }} <span class="text-danger">*</span></label>
                                            <div class="col-md-6">
                                                <input id="asesor_telefono" type="text" pattern="[0-9]{10}" class="form-control campo-tutor-req @error('asesor_telefono') is-invalid @enderror" name="asesor_telefono" value="{{ old('asesor_telefono', optional(Auth::user()->asesor)->telefono) }}" placeholder="Teléfono de 10 dígitos">
                                                @error('asesor_telefono')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                            </div>
                                        </div>

                                        <div class="form-group row mb-0">
                                            <label for="asesor_escuela" class="col-md-4 col-form-label text-md-right">{{ __('Escuela del Asesor:') }}</label>
                                            <div class="col-md-6">
                                                <input id="asesor_escuela" type="text" class="form-control @error('asesor_escuela') is-invalid @enderror" name="asesor_escuela" value="{{ old('asesor_escuela', optional(Auth::user()->asesor)->escuela_origen) }}" placeholder="Institución donde labora (opcional si es tu misma escuela)">
                                                <small class="form-text text-muted">Si trabaja en tu misma escuela, puedes dejarlo vacío y se asignará automáticamente.</small>
                                                @error('asesor_escuela')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bloque si NO tiene Tutor -->
                                    <div id="bloque_tutor_no" style="display: {{ $tieneAsesorVal == '0' ? 'block' : 'none' }};">
                                        <p class="text-muted small mb-3">
                                            Como no cuentas con tutor, proporciona un <strong>segundo número telefónico (personal, familiar o de tu escuela)</strong> y/o un <strong>correo electrónico alternativo</strong> de contacto:
                                        </p>

                                        <div class="form-group row">
                                            <label for="telefono_alternativo" class="col-md-4 col-form-label text-md-right">{{ __('Segundo Teléfono o Tel. Escuela:') }}</label>
                                            <div class="col-md-6">
                                                <input id="telefono_alternativo" type="text" pattern="[0-9]{10}" class="form-control @error('telefono_alternativo') is-invalid @enderror" name="telefono_alternativo" value="{{ old('telefono_alternativo') }}" placeholder="Teléfono de 10 dígitos (familiar o escuela)">
                                                @error('telefono_alternativo')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                            </div>
                                        </div>

                                        <div class="form-group row mb-0">
                                            <label for="correo_alternativo" class="col-md-4 col-form-label text-md-right">{{ __('Otro Correo Electrónico:') }}</label>
                                            <div class="col-md-6">
                                                <input id="correo_alternativo" type="email" class="form-control @error('correo_alternativo') is-invalid @enderror" name="correo_alternativo" value="{{ old('correo_alternativo') }}" placeholder="correo.alternativo@ejemplo.com">
                                                <small class="form-text text-muted">Proporciona al menos un teléfono alternativo o un correo alternativo.</small>
                                                @error('correo_alternativo')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <table class="table table-hover tabla-cursos mb-2">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col" colspan="3">Selecciona los concursos a los cuales te quieres inscribir:</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($concursos as $idx => $c)
                                        <tr>
                                            <td>{{ $c->nombre }}</td>
                                            <td>
                                                <input type="checkbox" aria-label="{{ $c->nombre }}" name="concurso[{{ $idx }}]" value="{{ $c->id }}" {{ is_array(old('concurso')) && in_array($c->id, old('concurso')) ? 'checked' : '' }}>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="alert alert-info py-2 px-3 w-100 mb-0 small">
                                <i class="fas fa-info-circle mr-1"></i>
                                <strong>Nota:</strong> Puedes inscribirte a <strong>uno o más concursos</strong> seleccionando las casillas correspondientes.
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="foto_asistente" class="col-md-4 col-form-label text-md-right">{{ __('Foto para credencial:') }} <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="foto_asistente" type="file" class="form-control @error('foto_asistente') is-invalid @enderror @error('image_croped') is-invalid @enderror" name="foto_asistente" accept="image/png, image/jpeg" required>
                                <input type="hidden" name="image_croped" id="image_croped" value="">
                                <small class="text-muted d-block">Imagen JPG, JPEG o PNG. Al seleccionarla, se abrirá una ventana para recortarla al tamaño oficial.</small>
                                <div id="crop_status" class="mt-2" style="display:none; color: #28a745; font-weight: bold;">
                                    <i class="fa fa-check-circle"></i> Fotografía recortada correctamente
                                </div>
                                <div id="preview_foto_wrapper" class="mt-2 p-2 bg-light border rounded text-center" style="display: none; max-width: 190px;">
                                    <small class="d-block text-muted font-weight-bold mb-1">Vista previa de tu fotografía:</small>
                                    <img id="preview_foto_recortada" src="" alt="Vista previa fotografía" class="img-thumbnail" style="max-height: 170px;">
                                </div>
                                @error('foto_asistente')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                @error('image_croped')
                                    <span class="text-danger d-block mt-1 font-weight-bold" role="alert">
                                        <strong>Debes recortar la fotografía en la ventana emergente antes de enviar.</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="constancia_escuela" class="col-md-4 col-form-label text-md-right">{{ __('Constancia de estudios:') }} <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="constancia_escuela" type="file" class="form-control @error('constancia_escuela') is-invalid @enderror" name="constancia_escuela" accept="image/png, image/jpeg" required>
                                <small class="text-muted d-block">Imagen JPG, JPEG o PNG de tu credencial o constancia escolar vigente.</small>
                                <div id="preview_constancia_wrapper" class="mt-2 p-2 bg-light border rounded text-center" style="display: none; max-width: 320px;">
                                    <small class="d-block text-muted font-weight-bold mb-1">Vista previa de constancia adjunta:</small>
                                    <img id="preview_constancia_img" src="" alt="Vista previa constancia" class="img-fluid rounded border" style="max-height: 220px;">
                                    <small id="preview_constancia_info" class="d-block text-muted mt-1"></small>
                                </div>
                                @error('constancia_escuela')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <center>
                        <div class="col-md-9 my-3 alert alert-warning text-center" style="font-size: 0.95rem;">
                            <b>IMPORTANTE:</b> Recuerda que tu inscripción estará finalizada hasta que el comité así te lo confirme por correo electrónico, de modo que te pedimos estar atento al mismo.
                        </div>
                        </center>

                        <div class="form-group row mb-4 text-center">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-lg px-5 shadow font-weight-bold" style="background-color: #004990; border-color: #004990; font-size: 1.15rem; padding: 12px 30px;">
                                    {{ __('Enviar solicitud de inscripción') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal de Recorte --}}
<div id="uploadimageModal" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Recorta tu imagen</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8 text-center">
                        <div id="image_demo" style="width:350px; margin-top:30px"></div>
                    </div>
                    <div class="col-md-4" style="padding-top:30px;">
                        <br /><br /><br />
                        <button type="button" class="btn btn-success crop_image">Recortar imagen</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('includes.doc_preview_script')

@push('scripts')
<script>
    function actualizarModoTutor() {
        var tieneSi = document.getElementById('tiene_asesor_si').checked;
        var bloqueSi = document.getElementById('bloque_tutor_si');
        var bloqueNo = document.getElementById('bloque_tutor_no');
        bloqueSi.style.display = tieneSi ? 'block' : 'none';
        bloqueNo.style.display = tieneSi ? 'none' : 'block';

        document.querySelectorAll('.campo-tutor-req').forEach(function(el) {
            if (tieneSi) {
                el.setAttribute('required', 'required');
            } else {
                el.removeAttribute('required');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        actualizarModoTutor();

        var form = document.getElementById('form_edit_asistente');
        if (form) {
            form.addEventListener('submit', function(e) {
                var tieneNo = document.getElementById('tiene_asesor_no').checked;
                if (tieneNo) {
                    var telAlt = (document.getElementById('telefono_alternativo').value || '').trim();
                    var corAlt = (document.getElementById('correo_alternativo').value || '').trim();
                    if (!telAlt && !corAlt) {
                        e.preventDefault();
                        alert('Como indicaste que no cuentas con tutor, proporciona al menos un segundo número de teléfono (o teléfono de la escuela) o un correo electrónico alternativo.');
                        document.getElementById('telefono_alternativo').focus();
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
