@extends('layouts.app_admin')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-8">
                    <h1 class="m-0 text-dark font-weight-bold">
                        <i class="fas fa-user-shield text-primary mr-2"></i> Gestión de Usuarios y Niveles de Acceso
                    </h1>
                    <p class="text-muted mb-0">Administra las cuentas con permisos de Administrador, Revisor y Credencialización.</p>
                </div>
                <div class="col-sm-4 text-right">
                    <a href="{{ route('revisores.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Volver al Panel
                    </a>
                </div>
            </div>
            <hr class="mt-2 mb-3">
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            @if (session('notification'))
                <div class="alert alert-success alert-dismissible fade show elevation-1 mb-3">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('notification') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif
            @if (session('notification_mal'))
                <div class="alert alert-danger alert-dismissible fade show elevation-1 mb-3">
                    <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('notification_mal') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show elevation-1 mb-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-7">
                    <div class="card card-primary card-outline elevation-1">
                        <div class="card-header bg-white">
                            <h3 class="card-title font-weight-bold">Cuentas del Comité / Staff</h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover table-striped mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Correo</th>
                                        <th>Nivel de Acceso</th>
                                        <th class="text-center">Cambiar Rol</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($usuarios as $u)
                                        <tr>
                                            <td class="align-middle font-weight-bold">
                                                {{ $u->nombre }} {{ $u->apellido_paterno }} {{ $u->apellido_materno }}
                                            </td>
                                            <td class="align-middle text-muted small">{{ $u->correo }}</td>
                                            <td class="align-middle">
                                                @if($u->esAdministrador())
                                                    <span class="badge badge-danger px-2 py-1">Administrador</span>
                                                @elseif($u->esCredencializacion())
                                                    <span class="badge badge-success px-2 py-1">Credencialización</span>
                                                @else
                                                    <span class="badge badge-info px-2 py-1">Revisor</span>
                                                @endif
                                            </td>
                                            <td class="align-middle text-center">
                                                <form action="{{ route('revisores.usuarios.rol', $u->id) }}" method="POST" class="form-inline justify-content-center">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="rol" class="form-control form-control-sm mr-1">
                                                        <option value="Administrador" {{ $u->esAdministrador() ? 'selected' : '' }}>Administrador</option>
                                                        <option value="Revisor" {{ $u->esRevisor() ? 'selected' : '' }}>Revisor</option>
                                                        <option value="Credencializacion" {{ $u->esCredencializacion() ? 'selected' : '' }}>Credencialización</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card card-light border mt-3">
                        <div class="card-body py-2 small text-muted">
                            <strong>Resumen de permisos por nivel:</strong>
                            <ul class="mb-0 pl-3 mt-1">
                                <li><strong>Administrador:</strong> Acceso total a todas las ventanas, editar inscripciones, fechas de convocatoria y gestión de usuarios.</li>
                                <li><strong>Revisor:</strong> Panel General (solo estadísticas), En Espera de Revisión (Validar), Inscritos con Folio (Ficha/Credencial/Imprimir), Directorio e Inscripción Manual.</li>
                                <li><strong>Credencialización:</strong> Acceso exclusivo a Inscritos con Folio con acciones de Ver Ficha, Vista Previa de Credencial e Imprimir Lista.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card card-success card-outline elevation-1">
                        <div class="card-header bg-white">
                            <h3 class="card-title font-weight-bold">
                                <i class="fas fa-user-plus text-success mr-1"></i> Crear Nueva Cuenta de Staff
                            </h3>
                        </div>
                        <form action="{{ route('revisores.usuarios.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Nombre(s) <span class="text-danger">*</span></label>
                                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Apellido Paterno <span class="text-danger">*</span></label>
                                        <input type="text" name="apellido_paterno" class="form-control" value="{{ old('apellido_paterno') }}" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Apellido Materno</label>
                                        <input type="text" name="apellido_materno" class="form-control" value="{{ old('apellido_materno') }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Correo Electrónico <span class="text-danger">*</span></label>
                                    <input type="email" name="correo" class="form-control" value="{{ old('correo') }}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Contraseña <span class="text-danger">*</span></label>
                                        <input type="password" name="contrasena" class="form-control" minlength="6" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Nivel de Acceso <span class="text-danger">*</span></label>
                                        <select name="rol" class="form-control" required>
                                            <option value="Revisor">Revisor</option>
                                            <option value="Credencializacion">Credencialización</option>
                                            <option value="Administrador">Administrador</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-light text-right">
                                <button type="submit" class="btn btn-success font-weight-bold">
                                    <i class="fas fa-save mr-1"></i> Crear Usuario
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
