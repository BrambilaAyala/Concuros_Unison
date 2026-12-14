@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white font-weight-bold text-primary">
                    <i class="fas fa-redo-alt mr-1"></i> Actualización de Documentos y Concursos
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

                    <form method="POST" id="form_edit_asistente" action="{{route('asistentes.actualizarRechazados', Auth::user()->id)}}" enctype="multipart/form-data">
                        @csrf
                        @method("PUT")
                        <input type="hidden" name="doc" value="{{ Auth::user()->documentos->id }}">

                        <div class="form-group">
                            <table class="table table-hover tabla-cursos mb-2">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col" colspan="3">Concursos en los que participas (puedes confirmar o ajustar tu selección)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($concursos as $idx => $concurso)
                                        @php
                                            $estaInscrito = in_array($concurso->id, old('concurso', $concursosInscritos ?? []));
                                        @endphp
                                        <tr>
                                            <td>
                                                {{ $concurso->nombre }}
                                                @if($estaInscrito)
                                                    <span class="badge badge-info ml-2">Inscrito actualmente</span>
                                                @endif
                                            </td>
                                            <td>
                                                <input type="checkbox" aria-label="{{ $concurso->nombre }}" name="concurso[{{ $idx }}]" value="{{ $concurso->id }}" {{ $estaInscrito ? 'checked' : '' }}>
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

                        @foreach ($cabecera['documentos_rechazados'] as $item)
                            @if ($item == 'Foto identificatoria')
                                <div class="form-group row">
                                    <label for="foto_asistente" class="col-md-4 col-form-label text-md-right">{{ __('Foto del Asistente') }} <span class="text-danger">*</span></label>
                                    
                                    <div class="col-md-6">
                                        <input id="foto_asistente" type="file" class="form-control @error('foto_asistente') is-invalid @enderror @error('image_croped') is-invalid @enderror" name="foto_asistente" accept="image/png, image/jpeg" required>
                                        <input type="hidden" name="image_croped" id="image_croped" value="">
                                        <small class="text-muted d-block">Imágenes con terminación JPG, JPEG y PNG.</small>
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
                                    </div>
                                </div>
                            @elseif($item == 'Constancia escolar')
                                <div class="form-group row">
                                    <label for="constancia_escuela" class="col-md-4 col-form-label text-md-right">{{ __('Constancia de estudio o credencial escolar:') }} <span class="text-danger">*</span></label>
        
                                    <div class="col-md-6">
                                        <input id="constancia_escuela" type="file" class="form-control @error('constancia_escuela') is-invalid @enderror" name="constancia_escuela" accept="image/png, image/jpeg" required autocomplete="constancia_escuela">
                                        <small class="text-muted d-block">Imágenes con terminación JPG, JPEG y PNG.</small>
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
                            @endif
                        @endforeach
                        
                        <center>
                        <div class="col-md-9 my-3 alert alert-warning text-center">
                            <b>IMPORTANTE:</b> Recuerda que tu inscripción estará finalizada hasta que el comité así te lo confirme por correo electrónico, de modo que te pedimos estar atento al mismo.
                        </div>
                        </center>

                        <div class="form-group row mb-0 text-center">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    {{ __('Reenviar solicitud de inscripción') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal --}}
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
@endsection
