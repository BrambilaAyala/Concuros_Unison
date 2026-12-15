		@php
			$staffUser = auth('revisor')->user();
			$esAdminNav = $staffUser && $staffUser->esAdministrador();
			$esCredNav = $staffUser && $staffUser->esCredencializacion();
		@endphp

		<!-- Navbar Superior -->
		<nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom" style="background-color: #ffffff; padding: 0.6rem 1.25rem;">
			<!-- Left navbar links -->
			<ul class="navbar-nav align-items-center">
				<li class="nav-item">
					<a class="nav-link text-secondary pl-0 pr-2" data-widget="pushmenu" href="#" role="button" title="Retraer o expandir menú lateral">
						<i class="fas fa-bars"></i>
					</a>
				</li>
				<li class="nav-item mr-2">
					<button type="button" id="btnToggleSidebarMode" class="btn btn-outline-secondary btn-xs" onclick="toggleSidebarCollapseMode()" title="Cambiar modo al retraer: parcial (íconos) u ocultar por completo">
						<i class="fas fa-columns mr-1"></i><span id="lblSidebarMode" class="d-none d-md-inline">Modo: Parcial</span>
					</button>
				</li>
				<li class="nav-item">
					<span class="font-weight-bold text-dark" style="font-size: 1rem; letter-spacing: 0.2px;">
						SICREFyM <span class="text-muted font-weight-normal" style="font-size: 0.9rem;">| Panel de {{ $staffUser ? $staffUser->etiquetaRol() : 'Administración' }}</span>
					</span>
				</li>
			</ul>

			<!-- Right navbar links -->
			<ul class="navbar-nav ml-auto align-items-center">
				<li class="nav-item">
					<div class="d-flex align-items-center">
						<span class="text-secondary mr-3 d-none d-sm-inline" style="font-size: 0.88rem;">
							<strong class="text-dark">{{ $staffUser->nombre ?? 'Administrador' }} {{ $staffUser->apellido_paterno ?? '' }}</strong>
							<span class="badge badge-light border ml-1">{{ $staffUser ? $staffUser->etiquetaRol() : 'Revisor' }}</span>
						</span>
						<a class="btn btn-outline-secondary btn-sm" href="{{ route('logout') }}"
							onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
							title="Cerrar sesión">
							<i class="fas fa-sign-out-alt mr-1"></i> Cerrar Sesión
						</a>
						<form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
							@csrf
						</form>
					</div>
				</li>
			</ul>
		</nav>
		<!-- /.navbar -->
    
		<!-- Main Sidebar Container -->
		<aside class="main-sidebar sidebar-dark-primary elevation-2" style="background-color: #343a40;">
			<!-- Brand Logo -->
			<a href="{{ $esCredNav ? route('revisores.lista-inscritos') : route('revisores.index') }}" class="brand-link" style="border-bottom: 1px solid #4b545c; background-color: #2c3136; padding: 12px 16px;">
				<img src="/img/icono-uni.ico" alt="Logo UNISON" class="brand-image img-circle" style="opacity: .95; max-height: 28px;">
				<span class="brand-text font-weight-bold text-white ml-2" style="font-size: 1.05rem; letter-spacing: 0.5px;">SICREFyM {{ $anioEdicionGlobal ?? \App\Evento::anioActual() }}</span>
			</a>

			<!-- Sidebar -->
			<div class="sidebar px-2 pt-2">
				<nav class="mt-2">
					<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
						@if(!$esCredNav)
							<li class="nav-item mb-1">
								<a href="{{ route('revisores.index') }}" id="tab-dashboard" title="Panel General" class="nav-link {{ request()->routeIs('revisores.index') ? 'active' : '' }}">
									<i class="nav-icon fas fa-tachometer-alt"></i>
									<p>Panel General</p>
								</a>
							</li>

							<li class="nav-item mb-1">
								<a href="{{ route('revisores.lista-espera') }}" id="tab-lista-espera" title="En Espera de Revisión" class="nav-link {{ request()->routeIs('revisores.lista-espera') || request()->routeIs('validaciones.*') ? 'active' : '' }}">
									<i class="nav-icon fas fa-clock"></i>
									<p>
										En Espera de Revisión
										@if(($conteoEsperaGlobal ?? 0) > 0)
											<span class="badge badge-secondary right font-weight-bold ml-1">{{ $conteoEsperaGlobal }}</span>
										@endif
									</p>
								</a>
							</li>
						@endif

						<li class="nav-item mb-1">
							<a href="{{ route('revisores.lista-inscritos') }}" id="tab-lista-inscritos" title="Inscritos con Folio" class="nav-link {{ request()->routeIs('revisores.lista-inscritos') || request()->routeIs('revisores.editar-asistente') ? 'active' : '' }}">
								<i class="nav-icon fas fa-id-card"></i>
								<p>Inscritos con Folio</p>
							</a>
						</li>

						@if(!$esCredNav)
							<li class="nav-item mb-1">
								<a href="{{ route('revisores.lista-asistentes') }}" id="tab-lista-asistentes" title="Directorio de Asistentes" class="nav-link {{ request()->routeIs('revisores.lista-asistentes') ? 'active' : '' }}">
									<i class="nav-icon fas fa-users"></i>
									<p>Directorio de Asistentes</p>
								</a>
							</li>

							<li class="nav-item mb-1">
								<a href="{{ route('revisores.crear-asistente') }}" id="tab-crear-asistente" title="Inscripción Manual" class="nav-link {{ request()->routeIs('revisores.crear-asistente') ? 'active' : '' }}">
									<i class="nav-icon fas fa-user-plus"></i>
									<p>Inscripción Manual</p>
								</a>
							</li>
						@endif

						@if($esAdminNav)
							<li class="nav-item mb-1">
								<a href="{{ route('revisores.usuarios') }}" id="tab-usuarios" title="Usuarios y Niveles de Acceso" class="nav-link {{ request()->routeIs('revisores.usuarios*') ? 'active' : '' }}">
									<i class="nav-icon fas fa-user-shield"></i>
									<p>Usuarios y Roles</p>
								</a>
							</li>
						@endif

						<li class="nav-header text-muted border-top mt-3 pt-2" style="border-top: 1px solid rgba(255,255,255,0.08) !important; font-size: 0.72rem; letter-spacing: 0.5px;">
							ACCESOS EXTERNOS
						</li>

						<li class="nav-item mb-1">
							<a href="{{ url('/') }}" target="_blank" title="Portal de Aspirantes" class="nav-link">
								<i class="nav-icon fas fa-external-link-alt"></i>
								<p>Portal de Aspirantes</p>
							</a>
						</li>
					</ul>
				</nav>
			</div>
		</aside>
