<div id="layoutSidenav"> <!-- Este div cierra en footer.html -->

    <!-- Barra de Navegación -->
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion">
            <div class="sb-sidenav-menu">
                <div class="nav">

                    <a class="nav-link seccion-dashboard mt-1" href="{{route('home')}}">
                        <div class="sb-nav-link-icon">
                            <img src="{{asset('iconos/home.svg')}}" alt="" srcset="" class="pe-1">
                            <span class="{{$vistaActiva == 'inicio' ? 'active pe-0' : ''}}">Inicio</span>
                        </div>
                    </a>
                    <div class="sb-sidenav-menu-heading">Opciones del Sistema</div>

                    
                    <!-- Sección Estudiantes -->
                    <a class="nav-link {{$seccion == 'estudiantes' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarEstudiantes">
                        <div class="sb-nav-link-icon">
                            <img src="{{asset('iconos/estudiantes.svg')}}" alt="" srcset="">
                        </div>
                        <span class="pe-1">Estudiantes</span>
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{$seccion == 'estudiantes' ? "show" : ''}}" id="colapsarEstudiantes">
                        <nav class="sb-sidenav-menu-nested nav">

                            <a class="nav-link {{$vistaActiva == 'listarEstudiantes' ? 'active pe-0' : ''}}" href="{{route("estudiantes.index")}}">Listar Estudiantes</a>
                            
                            <a class="nav-link {{$vistaActiva == 'crearEstudiante' ? 'active pe-0' : ''}}" href="{{route('estudiantes.create')}}">Registrar Estudiante</a>
                            
                            <a class="nav-link {{$vistaActiva == 'buscarEstudiante' ? 'active pe-0' : ''}}" href="{{route('estudiantes.search')}}">Buscar Estudiante</a>

                        </nav>
                    </div> <!-- Fin Sección Estudiantes -->

                    <!-- Sección Representantes -->
                    <a class="nav-link {{$seccion == 'representantes' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarRepresentantes">
                        <div class="sb-nav-link-icon">
                            <img src="{{asset('iconos/representantes.svg')}}" alt="" srcset="">
                        </div>
                        <span class="pe-1">Representantes</span>
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{$seccion == 'representantes' ? "show" : ''}}" id="colapsarRepresentantes">
                        <nav class="sb-sidenav-menu-nested nav">

                            <a class="nav-link {{$vistaActiva == 'verRepresentantes' ? 'active pe-0' : ''}}" href="{{route("representantes.index")}}">Listar Representantes</a>
                            
                            <a class="nav-link {{$vistaActiva == 'crearRepresentante' ? 'active pe-0' : ''}}" href="{{route('representantes.create')}}">Registrar Representante</a>
                            
                            <a class="nav-link {{$vistaActiva == 'buscarRepresentante' ? 'active pe-0' : ''}}" href="{{route('representantes.search')}}">Buscar Representante</a>

                        </nav>
                    </div> <!-- Fin Sección Representantes -->


                    <!-- Sección Reportes -->
                    <a class="nav-link {{$seccion == 'reportes' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarReportes">
                        <div class="sb-nav-link-icon">
                            <img src="{{asset('iconos/reporte.png')}}" width="26" height="26">
                        </div>
                        <span class="pe-1">Reportes</span>
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{$seccion == 'reportes' ? "show" : ''}}" id="colapsarReportes">
                        <nav class="sb-sidenav-menu-nested nav">

                            <a class="nav-link {{$vistaActiva == 'reportesEstudiantes' ? 'active pe-0' : ''}}" href="{{route("reportes.estudiantes")}}">Estudiantes</a>

                            <a class="nav-link {{$vistaActiva == 'reportesRepresentantes' ? 'active pe-0' : ''}}" href="{{route("reportes.representantes")}}">Representantes</a>
                        </nav>
                    </div> <!-- Fin Sección Reportes -->

                    <!-- Sección Opciones Generales -->
                    <a class="nav-link {{$seccion == 'generales' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarGeneral">
                        <div class="sb-nav-link-icon">
                            <img src="{{asset('iconos/opciones_generales.svg')}}" alt="" srcset="">
                        </div>
                            <span class="pe-1">Opciones Generales</span>
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{$seccion == 'generales' ? "show" : ''}}" id="colapsarGeneral">
                        <nav class="sb-sidenav-menu-nested nav">

                            <a class="nav-link {{$vistaActiva == 'asignar_representante' ? 'active pe-0' : ''}}" href="{{route("generales.asignar_representante")}}">Asignar Representante</a>
                            

                            @if(auth()->check() && auth()->user()->id_rol == 1)
                                <a class="nav-link {{$vistaActiva == 'terminar_anio' ? 'active pe-0' : ''}}" href="{{route("generales.terminar_anio")}}">Terminar Año Escolar</a>
                            @endif

                            <a class="nav-link {{$vistaActiva == 'asignar_grado' ? 'active pe-0' : ''}}" href="{{route("generales.asignar_grado")}}">Asignar Grado Masivo</a>

                        </nav>
                    </div> <!-- Fin Sección Opciones Generales -->

                    <!-- Sección Seguridad -->
                    <a class="nav-link {{$seccion == 'seguridad' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarSeguridad">
                        <div class="sb-nav-link-icon">
                            <img src="{{asset('iconos/seguridad.svg')}}" alt="" srcset="">
                        </div>
                            <span class="pe-1">Seguridad</span>
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{$seccion == 'seguridad' ? "show" : ''}}" id="colapsarSeguridad">
                        <nav class="sb-sidenav-menu-nested nav">

                            <a class="nav-link {{ in_array($vistaActiva, ['gestionar_cuenta', 'cambiar_contrasena', 'cambiar_preguntas']) ? 'active pe-0' : ''}}" href="{{route("seguridad.gestionar_cuenta")}}">Gestionar Cuenta</a>

                            @if(auth()->check() && auth()->user()->id_rol == 1)
                                <a class="nav-link {{$vistaActiva == 'listar_usuarios' ? 'active pe-0' : ''}}" href="{{route('seguridad.usuarios.index')}}">Listar Usuarios</a>
                            @endif

                            @if(auth()->check() && auth()->user()->id_rol == 1)
                                <a class="nav-link {{$vistaActiva == 'crear_usuario' ? 'active pe-0' : ''}}" href="{{route("seguridad.crear_usuario")}}">Crear Usuario</a>
                            @endif


                            @if(auth()->check() && auth()->user()->id_rol == 1)
                                <a class="nav-link {{$vistaActiva == 'buscar_usuario' ? 'active pe-0' : ''}}" href="{{route("seguridad.buscar_usuario")}}">Buscar Usuarios</a>
                            @endif

                            @if(auth()->check() && auth()->user()->id_rol == 1)
                                <a class="nav-link {{$vistaActiva == 'restaurar_sistema' ? 'active pe-0' : ''}}" href="{{route('seguridad.restaurar_sistema')}}">Restaurar Sistema</a>
                            @endif

                            @if(auth()->check() && auth()->user()->id_rol == 1)
                                <a class="nav-link {{$vistaActiva == 'auditoria_de_acceso' ? 'active pe-0' : ''}}" href="{{route('seguridad.auditoria_de_acceso')}}">Auditoría de Acceso</a>
                            @endif

                        </nav>
                    </div> <!-- Fin Sección Seguridad -->


                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Bienvenido al sistema</div>
                {{auth()->user()->name}}
            </div>
        </nav>
    </div> <!-- Fin de Barra de Navegación -->

