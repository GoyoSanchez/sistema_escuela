<div id="layoutSidenav"> <!-- Este div cierra en footer.html -->

    <!-- Barra de Navegación -->
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion">
            <div class="sb-sidenav-menu">
                <div class="nav">

                    <!-- ========== INICIO ========== -->
                    <a class="nav-link seccion-dashboard mt-1" href="{{route('home')}}">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-home" style="font-size: 1.2rem; width: 1.5rem; text-align: center;"></i>
                        </div>
                        <span class="{{$vistaActiva == 'inicio' ? 'active pe-0' : ''}}">Inicio</span>
                    </a>

                    <div class="sb-sidenav-menu-heading">Opciones del Sistema</div>

                    <!-- ========== ESTUDIANTES ========== -->
                    <a class="nav-link {{$seccion == 'estudiantes' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarEstudiantes">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-user-graduate" style="font-size: 1.2rem; width: 1.5rem; text-align: center;"></i>
                        </div>
                        <span class="pe-1">Estudiantes</span>
                        <div class="sb-sidenav-collapse-arrow">
                            <i class="fas fa-angle-down"></i>
                        </div>
                    </a>
                    <div class="collapse {{$seccion == 'estudiantes' ? 'show' : ''}}" id="colapsarEstudiantes">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link {{$vistaActiva == 'listarEstudiantes' ? 'active pe-0' : ''}}" href="{{route('estudiantes.index')}}">Listar Estudiantes</a>
                            <a class="nav-link {{$vistaActiva == 'crearEstudiante' ? 'active pe-0' : ''}}" href="{{route('estudiantes.create')}}">Registrar Estudiante</a>
                            <a class="nav-link {{$vistaActiva == 'buscarEstudiante' ? 'active pe-0' : ''}}" href="{{route('estudiantes.search')}}">Buscar Estudiante</a>

                            <!-- Submenú Reportes para Estudiantes -->
                            <a class="nav-link {{ in_array($vistaActiva, ['reportesEstudiantes', 'reportesEstudiantesInactivos']) ? '' : 'collapsed'}}" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarReportesEstudiantes">
                                <span class="pe-1">Reportes</span>
                                <div class="sb-sidenav-collapse-arrow">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="collapse {{ in_array($vistaActiva, ['reportesEstudiantes', 'reportesEstudiantesInactivos']) ? 'show' : ''}}" id="colapsarReportesEstudiantes">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link {{$vistaActiva == 'reportesEstudiantes' ? 'active pe-0' : ''}}" href="{{ route('reportes.estudiantes') }}">Estudiantes Activos</a>
                                    <a class="nav-link {{$vistaActiva == 'reportesEstudiantesInactivos' ? 'active pe-0' : ''}}" href="{{ route('reportes.estudiantes_inactivos') }}">Estudiantes Inactivos</a>
                                </nav>
                            </div>
                        </nav>
                    </div>

                    <!-- ========== REPRESENTANTES ========== -->
                    <a class="nav-link {{$seccion == 'representantes' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarRepresentantes">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-user-tie" style="font-size: 1.2rem; width: 1.5rem; text-align: center;"></i>
                        </div>
                        <span class="pe-1">Representantes</span>
                        <div class="sb-sidenav-collapse-arrow">
                            <i class="fas fa-angle-down"></i>
                        </div>
                    </a>
                    <div class="collapse {{$seccion == 'representantes' ? 'show' : ''}}" id="colapsarRepresentantes">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link {{$vistaActiva == 'verRepresentantes' ? 'active pe-0' : ''}}" href="{{route('representantes.index')}}">Listar Representantes</a>
                            <a class="nav-link {{$vistaActiva == 'crearRepresentante' ? 'active pe-0' : ''}}" href="{{route('representantes.create')}}">Registrar Representante</a>
                            <a class="nav-link {{$vistaActiva == 'buscarRepresentante' ? 'active pe-0' : ''}}" href="{{route('representantes.search')}}">Buscar Representante</a>

                            <!-- Submenú Reportes para Representantes -->
                            <a class="nav-link {{ in_array($vistaActiva, ['reportesRepresentantes']) ? '' : 'collapsed'}}" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarReportesRepresentantes">
                                <span class="pe-1">Reportes</span>
                                <div class="sb-sidenav-collapse-arrow">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="collapse {{ in_array($vistaActiva, ['reportesRepresentantes']) ? 'show' : ''}}" id="colapsarReportesRepresentantes">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link {{$vistaActiva == 'reportesRepresentantes' ? 'active pe-0' : ''}}" href="{{ route('reportes.representantes') }}">Representantes</a>
                                </nav>
                            </div>
                        </nav>
                    </div>

                    <!-- ========== PERSONAL ========== -->
                    <a class="nav-link {{$seccion == 'personal' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarPersonal">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-id-card" style="font-size: 1.2rem; width: 1.5rem; text-align: center;"></i>
                        </div>
                        <span class="pe-1">Personal</span>
                        <div class="sb-sidenav-collapse-arrow">
                            <i class="fas fa-angle-down"></i>
                        </div>
                    </a>
                    <div class="collapse {{$seccion == 'personal' ? 'show' : ''}}" id="colapsarPersonal">
                        <nav class="sb-sidenav-menu-nested nav">
                            <!-- Registrar Personal -->
                            <a class="nav-link {{$vistaActiva == 'personal.create' ? 'active pe-0' : ''}}" href="{{ route('personal.create') }}">Registrar Personal</a>

                            <!-- Listar Personal (desplegable) -->
                            <a class="nav-link {{ in_array($vistaActiva, ['personal.empleados', 'personal.administrativos', 'personal.docentes', 'personal.obreros', 'personal.index']) ? '' : 'collapsed'}}" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarListarPersonal">
                                <span class="pe-1">Listar Personal</span>
                                <div class="sb-sidenav-collapse-arrow">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="collapse {{ in_array($vistaActiva, ['personal.empleados', 'personal.administrativos', 'personal.docentes', 'personal.obreros', 'personal.index']) ? 'show' : ''}}" id="colapsarListarPersonal">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link {{ in_array($vistaActiva, ['personal.administrativos', 'personal.docentes']) ? '' : 'collapsed'}}" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarEmpleados">
                                        <span class="pe-1">Empleados</span>
                                        <div class="sb-sidenav-collapse-arrow">
                                            <i class="fas fa-angle-down"></i>
                                        </div>
                                    </a>
                                    <div class="collapse {{ in_array($vistaActiva, ['personal.administrativos', 'personal.docentes']) ? 'show' : ''}}" id="colapsarEmpleados">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link {{$vistaActiva == 'personal.directivos' ? 'active pe-0' : ''}}" href="{{ route('personal.directivos') }}">Directivos</a>
                                            <a class="nav-link {{$vistaActiva == 'personal.administrativos' ? 'active pe-0' : ''}}" href="{{ route('personal.administrativos') }}">Administrativos</a>
                                            <a class="nav-link {{$vistaActiva == 'personal.docentes' ? 'active pe-0' : ''}}" href="{{ route('personal.docentes') }}">Docentes</a>
                                        </nav>
                                    </div>
                                    <a class="nav-link {{$vistaActiva == 'personal.obreros' ? 'active pe-0' : ''}}" href="{{ route('personal.obreros') }}">Obreros</a>
                                    <a class="nav-link {{$vistaActiva == 'personal.index' ? 'active pe-0' : ''}}" href="{{ route('personal.index') }}">Todos</a>
                                </nav>
                            </div>

                            <!-- Buscar Personal -->
                            <a class="nav-link {{$vistaActiva == 'buscarPersonal' ? 'active pe-0' : ''}}" href="{{ route('personal.search') }}">Buscar Personal</a>

                            <!-- Reportes Personal (submenú) -->
                            <a class="nav-link {{ in_array($vistaActiva, ['reportesPersonalEmpleados', 'reportesPersonalObreros']) ? '' : 'collapsed'}}" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarReportesPersonal">
                                <span class="pe-1">Reportes</span>
                                <div class="sb-sidenav-collapse-arrow">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="collapse {{ in_array($vistaActiva, ['reportesPersonalEmpleados', 'reportesPersonalObreros']) ? 'show' : ''}}" id="colapsarReportesPersonal">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link {{$vistaActiva == 'reportesPersonalEmpleados' ? 'active pe-0' : ''}}" href="{{ route('reportes.personal_empleados') }}">Empleados</a>
                                    <a class="nav-link {{$vistaActiva == 'reportesPersonalObreros' ? 'active pe-0' : ''}}" href="{{ route('reportes.personal_obreros') }}">Obreros</a>
                                </nav>
                            </div>
                        </nav>
                    </div>

                    <!-- ========== ESTADÍSTICAS ========== -->
                    <a class="nav-link {{$seccion == 'estadisticas' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarEstadisticas">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-chart-bar" style="font-size: 1.2rem; width: 1.5rem; text-align: center;"></i>
                        </div>
                        <span class="pe-1">Estadísticas</span>
                        <div class="sb-sidenav-collapse-arrow">
                            <i class="fas fa-angle-down"></i>
                        </div>
                    </a>
                    <div class="collapse {{$seccion == 'estadisticas' ? 'show' : ''}}" id="colapsarEstadisticas">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link {{$vistaActiva == 'estadisticas.index' ? 'active pe-0' : ''}}" href="{{ route('estadisticas.index') }}">Gráficos</a>
                        </nav>
                    </div>

                    <!-- ========== OPCIONES GENERALES ========== -->
                    <a class="nav-link {{$seccion == 'generales' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarGeneral">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-cogs" style="font-size: 1.2rem; width: 1.5rem; text-align: center;"></i>
                        </div>
                        <span class="pe-1">Opciones Generales</span>
                        <div class="sb-sidenav-collapse-arrow">
                            <i class="fas fa-angle-down"></i>
                        </div>
                    </a>
                    <div class="collapse {{$seccion == 'generales' ? 'show' : ''}}" id="colapsarGeneral">
                        <nav class="sb-sidenav-menu-nested nav">
                            @if(auth()->check() && auth()->user()->id_rol == 1)
                                <a class="nav-link {{$vistaActiva == 'terminar_anio' ? 'active pe-0' : ''}}" href="{{route('generales.terminar_anio')}}">Terminar Año Escolar</a>
                            @endif
                            <a class="nav-link {{$vistaActiva == 'asignar_grado' ? 'active pe-0' : ''}}" href="{{route('generales.asignar_grado')}}">Asignar Grado Masivo</a>
                        </nav>
                    </div>

                    <!-- ========== CARNETIZACIÓN ========== -->
                    <a class="nav-link {{$seccion == 'carnetizacion' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarCarnetizacion">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-id-card" style="font-size: 1.2rem; width: 1.5rem; text-align: center;"></i>
                        </div>
                        <span class="pe-1">Carnetización</span>
                        <div class="sb-sidenav-collapse-arrow">
                            <i class="fas fa-angle-down"></i>
                        </div>
                    </a>
                    <div class="collapse {{$seccion == 'carnetizacion' ? 'show' : ''}}" id="colapsarCarnetizacion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link {{$vistaActiva == 'carnets.index' ? 'active pe-0' : ''}}" href="{{route('carnets.index')}}">Carnets Emitidos</a>
                            <a class="nav-link {{$vistaActiva == 'carnets.create' ? 'active pe-0' : ''}}" href="{{route('carnets.create')}}">Generar Carnet</a>
                        </nav>
                    </div>

                    <!-- ========== SEGURIDAD ========== -->
                    <a class="nav-link {{$seccion == 'seguridad' ? '' : 'collapsed'}} seccion-dashboard" href="#" data-bs-toggle="collapse" data-bs-target="#colapsarSeguridad">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-shield-alt" style="font-size: 1.2rem; width: 1.5rem; text-align: center;"></i>
                        </div>
                        <span class="pe-1">Seguridad</span>
                        <div class="sb-sidenav-collapse-arrow">
                            <i class="fas fa-angle-down"></i>
                        </div>
                    </a>
                    <div class="collapse {{$seccion == 'seguridad' ? 'show' : ''}}" id="colapsarSeguridad">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link {{ in_array($vistaActiva, ['gestionar_cuenta', 'cambiar_contrasena', 'cambiar_preguntas']) ? 'active pe-0' : ''}}" href="{{route('seguridad.gestionar_cuenta')}}">Gestionar Cuenta</a>
                            @if(auth()->check() && auth()->user()->id_rol == 1)
                                <a class="nav-link {{$vistaActiva == 'listar_usuarios' ? 'active pe-0' : ''}}" href="{{route('seguridad.usuarios.index')}}">Listar Usuarios</a>
                                <a class="nav-link {{$vistaActiva == 'crear_usuario' ? 'active pe-0' : ''}}" href="{{route('seguridad.crear_usuario')}}">Crear Usuario</a>
                                <a class="nav-link {{$vistaActiva == 'buscar_usuario' ? 'active pe-0' : ''}}" href="{{route('seguridad.buscar_usuario')}}">Buscar Usuarios</a>
                                <a class="nav-link {{$vistaActiva == 'restaurar_sistema' ? 'active pe-0' : ''}}" href="{{route('seguridad.restaurar_sistema')}}">Restaurar Sistema</a>
                                <a class="nav-link {{$vistaActiva == 'auditoria_de_acceso' ? 'active pe-0' : ''}}" href="{{route('seguridad.auditoria_de_acceso')}}">Auditoría de Acceso</a>
                            @endif
                        </nav>
                    </div>

                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Bienvenido al sistema</div>
                {{auth()->user()->name}}
            </div>
        </nav>
    </div> <!-- Fin de Barra de Navegación -->