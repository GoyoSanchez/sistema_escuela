<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CambiarContrasenaRequest; // Importa el Form Request
use App\Models\Role;
use App\Models\User;
use App\Models\PreguntaSeguridad;
use App\Models\RespuestaSeguridadUsuario;
use App\Models\RouteLog;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Estudiante;
use Illuminate\Support\Carbon;
use Symfony\Component\Process\Process;
use Illuminate\Database\Eloquent\Builder;

class SeguridadController extends Controller
{
    private $seccion;
    private $scripts;

    public function __construct(){
        $this->seccion = "seguridad";
        $this->scripts = asset("js/seguridad.js");
    }

    public function AutentificarUsuario () {
        $vistaActiva = "gestionar_cuenta";
        return view("seguridad.gestionar_cuenta", [
            "vistaActiva" => $vistaActiva,
            "seccion" => $this->seccion,
            "scripts" => $this->scripts,
        ]);
    }
    
    public function validarGestionCuentaAjax(Request $request)
    {
        $request->validate([
            'currentPassword' => 'required',
        ]);
    
        $user = Auth::user();
    
        if (!Hash::check($request->input('currentPassword'), $user->password)) {
            return response()->json(['status' => 'error', 'message' => 'La contraseña ingresada es incorrecta.']);
        }

        // // Si la validación es exitosa, crea el pase de sesión.
        $request->session()->put('gestionar_cuenta_validado', true);

        return response()->json(['status' => 'success', 'redirect_url' => route('seguridad.opciones_gestionar_cuenta')]);
    }

    public function mostrarOpcionesGestionarCuenta (Request $request) {
        // Verificación de la sesión para evitar la navegación entre vistas 
        if (!$request->session()->has('gestionar_cuenta_validado')) {
            return redirect()->route('seguridad.gestionar_cuenta');
        }
        session()->forget('gestionar_cuenta_validado');
        $request = session()->put('opciones_validado', true);
        $vistaActiva = "gestionar_cuenta";
        return response(view("seguridad.opciones_gestionar_cuenta", [
            "vistaActiva" => $vistaActiva,
            "seccion" => $this->seccion,
            "scripts" => $this->scripts,
        ]))->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
    
    public function mostrarCambiarContrasenaVista (Request $request)
    {
        // Verificación de la sesión para evitar la navegación entre vistas 
        if (!$request->session()->has('opciones_validado')) {
            return redirect()->route('seguridad.gestionar_cuenta');
        }
        session()->forget('opciones_validado');

        $vistaActiva = "cambiar_contrasena";

        return response(view("seguridad.cambiar_contrasena", [
            "vistaActiva" => $vistaActiva,
            "seccion" => $this->seccion,
            "scripts" => $this->scripts,
        ]))->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function mostrarActualizarPreguntasSeguridadVista (Request $request) 
    {
        // Verificación de la sesión para evitar la navegación entre vistas 
        if (!$request->session()->has('opciones_validado')) {
            return redirect()->route('seguridad.gestionar_cuenta');
        }
        session()->forget('opciones_validado');

        $vistaActiva = "cambiar_preguntas";

        $preguntasSeguridad = PreguntaSeguridad::all(); // Obtener todas las preguntas disponibles
        $preguntasUsuario = RespuestaSeguridadUsuario::where('usuario_cedula', Auth::id())->with('pregunta')->get();

        return response(view("seguridad.cambiar_preguntas_seguridad", [
            "vistaActiva" => $vistaActiva,
            "seccion" => $this->seccion,
            "scripts" => $this->scripts,
            "preguntasSeguridad" => $preguntasSeguridad, // Pasar las preguntas disponibles
            "preguntasUsuario" => $preguntasUsuario, // Pasar las preguntas del usuario
        ]))->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }


    public function cambiarContrasena(CambiarContrasenaRequest $request)
    {
        // Obtener el usuario autenticado
        $user = Auth::user();

        $currentPasswordInput = $request->input('currentPassword');
        
        // Valida si el campo no está presente o está vacío
        if (empty($currentPasswordInput)) {
            throw ValidationException::withMessages([
                // 'currentPassword' debe coincidir con el nombre del campo en el front-end
                'currentPassword' => ['La contraseña actual es requerida para continuar.'],
            ]);
        }
        
        // Valida si el valor no coincide con el hash del usuario
        if (!Hash::check($currentPasswordInput, $user->password)) {
            throw ValidationException::withMessages([
                'currentPassword' => ['La contraseña actual es incorrecta.'],
            ]);
        }

        // Hashear la nueva contraseña
        $newPassword = $request->input('newPassword');

        // Actualizar la contraseña del usuario en la base de datos
        $user->password = $newPassword;
        $user->save();

        // Redirigir al usuario con un mensaje de éxito
        return response()->json([
            'status' => 'success', 
            'message' => '¡La has cambiado exitosamente!',
            'redirect_url' => route('seguridad.gestionar_cuenta')
        ]);
    }

    public function actualizarPreguntasSeguridad(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'pregunta1' => 'nullable|different:pregunta2,pregunta3',
            'pregunta2' => 'nullable|different:pregunta1,pregunta3',
            'pregunta3' => 'nullable|different:pregunta1,pregunta2',
            'respuesta1' => 'nullable|required_if:cambiar_pregunta_1,on',
            'respuesta2' => 'nullable|required_if:cambiar_pregunta_2,on',
            'respuesta3' => 'nullable|required_if:cambiar_pregunta_3,on',
            'orden1' => 'required_if:cambiar_pregunta_1,on|integer|min:1|max:3', // Mantenemos esta regla
            'orden2' => 'required_if:cambiar_pregunta_2,on|integer|min:1|max:3', // Mantenemos esta regla
            'orden3' => 'required_if:cambiar_pregunta_3,on|integer|min:1|max:3', // Mantenemos esta regla
        ], [
            'different' => 'Debes seleccionar preguntas diferentes.',
            'required_if' => 'Debes proporcionar una respuesta si deseas cambiar esta pregunta.',
        ]);

        for ($i = 1; $i <= 3; $i++) {
            $cambiarPregunta = $request->input('cambiar_pregunta_' . $i);
            $preguntaId = $request->input('pregunta' . $i);
            $respuesta = $request->input('respuesta' . $i);
            $orden = $request->input('orden' . $i);

            if ($cambiarPregunta === 'on' && $preguntaId && $respuesta && $orden) {
                // Intentar encontrar una respuesta existente para esta pregunta del usuario
                $respuestaExistente = RespuestaSeguridadUsuario::where('usuario_cedula', $user->cedula)
                    ->where('orden', $orden)
                    ->first();

                if ($respuestaExistente) {
                    // Actualizar la respuesta existente
                    $respuestaExistente->pregunta_id = $preguntaId; // <--- Añade esta línea
                    $respuestaExistente->respuesta_hash = Hash::make($respuesta);
                    $respuestaExistente->save();
                } else {
                    // Crear una nueva respuesta si no existía
                    RespuestaSeguridadUsuario::create([
                        'usuario_cedula' => $user->cedula,
                        'pregunta_id' => $preguntaId,
                        'respuesta_hash' => Hash::make($respuesta),
                        'orden' => $orden,
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true, 
            'message' => 'Preguntas de seguridad actualizadas exitosamente.',
            'redirect_url' => route('seguridad.gestionar_cuenta')
        ]);
    }


    public function crearUsuario () {
        $vistaActiva = "crear_usuario";
        $roles = Role::all();

        return view("seguridad.crear_usuario", [
            "vistaActiva" => $vistaActiva,
            "roles" => $roles,
            "seccion" => $this->seccion,
            "scripts" => $this->scripts
        ]);
    }

    // Función para generar una contraseña inicial
    private function generarContrasenaInicial($cedula, $nombre)
    {
        // Limpiamos los datos
        $cedulaLimpia = preg_replace('/[^0-9]/', '', $cedula);
        $nombreLimpio = strtolower(str_replace(' ', '', $nombre));

        // Extraemos las primeras 3 letras del nombre y los últimos 4 dígitos de la cédula
        $primeras3letras = substr($nombreLimpio, 0, 3);
        $ultimos4digitos = substr($cedulaLimpia, -4);

        // Combinamos todo para crear la contraseña
        $contrasena = $primeras3letras . $ultimos4digitos . '!';

        return $contrasena;
    }

    public function procesarCrearUsuario (Request $request) {
        try {
            // Genera la contraseña inicial con la función generarContrasenaInicial
            $contrasenaInicial = $this->generarContrasenaInicial(
                $request->post("cedula"),
                $request->post("nombreCompleto")
            );

            $usuario = new User();
            $usuario->name = $request->post("nombreCompleto");
            $usuario->cedula = $request->post("cedula");
            $usuario->password = $contrasenaInicial;
            $usuario->id_rol = $request->post("id_rol");
            $usuario->save();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'La primera vez que inicie sesión, use la contraseña por defecto: ' . $contrasenaInicial,
                'usuario' => "usuario"
            ]);
            
        } catch (ValidationException $error) {
            return mensajeErrorModelo($error);
        } catch (\Exception $error) {
            return mensajeErrorInesperado($error);
        }
    }


    public function buscarUsuario (Request $request) {
        $vistaActiva = "buscar_usuario";
        $cedula = $request->query('cedula');

        return view("seguridad.buscar_usuario", [
            "vistaActiva" => $vistaActiva,
            "seccion" => $this->seccion,
            "scripts" => $this->scripts,
            "cedula" => $cedula,
        ]);
    }

    public function listarUsuarios(Request $request)
    {
        $vistaActiva = 'listar_usuarios';
        $seccion = $this->seccion;

        $ordenarPor = $request->get('ordenarPor', 'cedula');
        $ordenDireccion = strtolower($request->get('ordenDireccion', 'asc')) === 'desc' ? 'desc' : 'asc';

        $columnasValidas = ['cedula', 'name', 'activo', 'created_at'];
        if (!in_array($ordenarPor, $columnasValidas, true)) {
            $ordenarPor = 'cedula';
        }

        $usuarios = User::with('rol')
            ->orderBy($ordenarPor, $ordenDireccion)
            ->paginate(7);

        return view('seguridad.listar_usuarios', [
            'vistaActiva' => $vistaActiva,
            'seccion' => $seccion,
            'usuarios' => $usuarios,
            'ordenarPor' => $ordenarPor,
            'ordenDireccion' => $ordenDireccion,
        ]);
    }


    public function mostrarLogsRutas (Request $request) {
        // Reglas de validación de los datos obtenidos
        $rules = [
            'usuario' => 'nullable|string|min:2|max:60',
            'ruta' => 'nullable|string|min:3|max:150',
            'fecha_desde' => 'nullable|date|before_or_equal:fecha_hasta',
            'fecha_hasta' => 'nullable|date|after_or_equal:fecha_desde',
        ];

        // Mensajes de la validación de los datos
        $messages = [
            // Mensajes genéricos para 'min' y 'max'
            'usuario.min' => 'El filtro de Usuario debe contener al menos 2 caracteres.',
            'usuario.max' => 'El filtro de Usuario no debe exceder los 60 caracteres.',
            'ruta.min' => 'El filtro de Ruta debe contener al menos 3 caracteres.',
            'ruta.max' => 'El filtro de Ruta no debe exceder los 150 caracteres.',
            'fecha_desde.date' => 'El formato de Fecha Desde no es válido.',
            'fecha_desde.before_or_equal' => 'La Fecha Desde no puede ser posterior a la Fecha Hasta.',
            'fecha_hasta.date' => 'El formato de Fecha Hasta no es válido.',
            'fecha_hasta.after_or_equal' => 'La Fecha Hasta no puede ser anterior a la Fecha Desde.',
        ];

        // Crear y ejecutar la validación
        $validator = Validator::make($request->all(), $rules, $messages);

        // Comprobar si hay fallos
        if ($validator->fails()) {
            // Redirige hacia atrás con los errores y los inputs anteriores (comportamiento estándar)
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Consulta de Logs
        $logs = RouteLog::query()
            // Cargar la relación 'usuario' para futuras referencias si es necesario
            ->with('usuario'); 
        
        // --- LÓGICA DE FILTRADO ---

        // Filtro por Usuario (Nombre o Cédula)
        if ($request->filled('usuario')) {
            $searchTerm = $request->usuario;
            
            // Usamos whereHas para filtrar logs basados en las propiedades del USUARIO relacionado
            $logs->whereHas('usuario', function (Builder $query) use ($searchTerm) {
                $query->where('name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('cedula', 'like', '%' . $searchTerm . '%');
            });
        }

        // Filtro por Rol (ID)
        if ($request->filled('rol')) {
        $roleId = $request->rol;
        
        $logs->whereHas('usuario', function (Builder $query) use ($roleId) {
            $query->where('id_rol', $roleId); // Asumiendo que 'id_rol' es el campo en la tabla 'usuarios'
        });
    }

        // Filtro por Ruta (Contiene)
        if ($request->filled('ruta')) {
            $logs->where('route_path', 'like', '%' . $request->ruta . '%');
        }
        
        // Filtro de rangos por fecha
        if ($request->filled(['fecha_desde', 'fecha_hasta'])) {
            $fechaDesde = $request->fecha_desde;
            $fechaHasta = $request->fecha_hasta;
            
            // Usamos whereBetween y añadimos 1 día a la fecha 'Hasta' para incluir todo ese día.
            // Las fechas de los logs se suelen guardar con hora, por lo que es mejor asegurar
            // que la búsqueda incluya hasta el final del día ('23:59:59') de la fecha_hasta.
            $logs->whereBetween('created_at', [
                $fechaDesde . ' 00:00:00',
                $fechaHasta . ' 23:59:59',
            ]);
        }
        // -------------------------

        // Finalizar la Consulta
        $logs = $logs->latest() // Ordenamos para mostrar lo más reciente primero (Timeline)
                    ->paginate(15)
                    ->withQueryString(); // Mantiene los filtros en la paginación
        
        // Obtener datos para los otros filtros
        // (Estos datos se necesitan en la vista para poblar los dropdowns estáticos)
        $usuarios = User::all(['cedula', 'name'])->sortBy('name'); 
        $roles = Role::all(['id_rol', 'nombre'])->sortBy('nombre'); 

        // Retornar la vista con los datos
        return view('seguridad.auditoria_de_acceso', [
            'vistaActiva' => 'auditoria_de_acceso',
            'seccion' => $this->seccion,
            "scripts" => $this->scripts,
            'logs' => $logs,
            'usuarios' => $usuarios, // Todavía necesario si lo usas en otro lado
            'roles' => $roles,
        ]);
    }


    public function restaurarSistema () 
    {
        $vistaActiva = 'restaurar_sistema';

        return view('seguridad.restaurar_sistema', [
            'vistaActiva' => $vistaActiva,
            'seccion' => $this->seccion,
            'scripts' => $this->scripts,
        ]);
    }

    public function confirmarRestaurarSistema(Request $request)
    {
        if ($request->isMethod('post')) {
            if (! $request->boolean('confirmar')) {
                return redirect()->route('seguridad.restaurar_sistema');
            }

            return redirect()->route('seguridad.restaurar_sistema.confirmacion');
        }

        $vistaActiva = 'restaurar_sistema';

        $disk = Storage::disk('db_backups');

        $paths = collect($disk->allFiles());

        $exts = [".sql"];

        $items = $paths->filter(fn($p) => Str::endsWith(Str::lower($p), $exts))
            ->map(function ($p) use ($disk) {
                $size = $disk->size($p);
                $ts   = $disk->lastModified($p);

        
                return [
                    'name' => basename($p),
                    'path' => $p,
                    'size' => $this->humanSize($size),
                    'modified_at' => Carbon::createFromTimestamp($ts)->toDateTimeString(),
                ];
            })->sortByDesc('modified_at')
            ->values();




        return view('seguridad.restaurar_sistema_confirmacion', [
            'vistaActiva' => $vistaActiva,
            'items'       => $items,
            'seccion'     => $this->seccion,
            'scripts'     => $this->scripts,
        ]);
    }

    /**
     * Tamaño legible (B, KB, MB, GB)
     * función que se utiliza para mostrar el tamaño de los archivos de respaldo
     */
    function humanSize(int $bytes): string
    {
        $u = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0; $v = $bytes;
        while ($v >= 1024 && $i < count($u) - 1) { $v /= 1024; $i++; }
        return number_format($v, $i === 0 ? 0 : 2) . ' ' . $u[$i];
    }



    public function restaurar(Request $request)
    {
        $file = $request->query('archivo') ?? $request->input('archivo');
    if (!$file || !Str::endsWith(Str::lower($file), '.sql')) {
        return back()->with('error', 'Archivo inválido o no especificado.');
    }

    $root = config('filesystems.disks.db_backups.root');
    $dump = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $file;
    if (!file_exists($dump)) {
        return back()->with('error', 'El archivo no existe en la carpeta de respaldos.');
    }

    // Credenciales desde .env
    $mysql = env('MYSQL_BIN', 'C:\xampp\mysql\bin\mysql.exe');
    $host  = env('DB_HOST', '127.0.0.1');
    $port  = env('DB_PORT', 3306);
    $db    = env('DB_DATABASE', 'escuela');
    $user  = env('DB_USERNAME', 'root');
    $pass  = env('DB_PASSWORD', '');  // puede ser vacío

    // Construimos el comando SIN -p si la contraseña está vacía
    $parts = [
        '"' . $mysql . '"',
        '--host=' . $host,
        '--port=' . (string)$port,
        '--user=' . ($user ?: 'root'),
        $db,
    ];
    if ($pass !== '') {
        // usa --password=... solo si hay clave
        $parts[] = '--password=' . escapeshellarg($pass);
    }

    // Redirección del dump (CMD/PowerShell): ruta entre comillas
    $cmd = implode(' ', $parts) . ' < ' . escapeshellarg($dump);

    // Ejecutar y capturar salida y código de retorno
    $lines = [];
    $code  = 0;
    exec($cmd . ' 2>&1', $lines, $code);

    if ($code !== 0) {
        return back()->with('error', "Error al restaurar (code {$code}):\n" . implode("\n", $lines));
    }

    // Cerramos sesión del usuario actual si la base de datos se restauró correctamente
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('auth.login');
    }





    public function search (Request $request) {

        // Primero intenta obtener la cédula desde la solicitud, luego desde la sesión
        $cedula = $request->get("cedula");

        if ($cedula) {

            $user = User::where("cedula", $cedula)->first();

            // Si se encuentra un estudiante con la cédula redirigimos a la pagina de edición
            if ($user) {
                return redirect()->route("seguridad.edit", ["cedula" => $cedula]);
            } else {
                return redirect()->route("seguridad.search")->with("error", "No existe ningún usuario con la cédula {$cedula}");
            }
            
        }

        // Si no se proporciona cédula o cualquier otro caso, retorna la vista por defecto
        $seccion = "seguridad";
        $vistaActiva = "buscarUsuario";
        
        return view("seguridad.buscar_usuario", compact("seccion", "vistaActiva"));
    }

    public function edit ($cedula) {
        $user = User::where("cedula", $cedula)->first();
        $rol = Role::where("id_rol", $user->id_rol)->first()->nombre;

        if (!$user) {
            return redirect()->route("seguridad.search")->with("error", "No existe ningún usuario con la cédula {$cedula}");
        }

        $vistaActiva = "buscar_usuario";

        return view("seguridad.editar_usuario", [
            "vistaActiva" => $vistaActiva,
            "seccion" => $this->seccion,
            "scripts" => $this->scripts,
            "user" => $user,
            "rol" => $rol
        ]);
    }

    public function desactivarUsuario($cedula)
    {
        $user = User::where('cedula', $cedula)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Usuario no encontrado.');
        }

        if (Auth::id() == $user->cedula) {
            return redirect()->back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        $user->activo = false;
        $user->save();

        return redirect()->back()
            ->with('success', 'Usuario desactivado exitosamente.')
            ->with('success_action', 'user_deactivated')
            ->with('success_title', 'Usuario desactivado');
    }

    public function activarUsuario($cedula)
    {
        $user = User::where('cedula', $cedula)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Usuario no encontrado.');
        }

        $user->activo = true;
        $user->save();

        return redirect()->back()
            ->with('success', 'Usuario activado exitosamente.')
            ->with('success_action', 'user_activated')
            ->with('success_title', 'Usuario activado');
    }

    public function reiniciarContrasena($cedula)
    {
        $user = User::where('cedula', $cedula)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Usuario no encontrado.');
        }

        // Generar la nueva contraseña (Contraseña genérica del sistema).
        $nuevaContrasenaInicial = $this->generarContrasenaInicial($user->cedula, $user->name);

        try {
            DB::transaction(function () use ($user, $nuevaContrasenaInicial) {
                $user->password = $nuevaContrasenaInicial;
                $user->save();

                RespuestaSeguridadUsuario::where('usuario_cedula', $user->cedula)->delete();
            });

            return redirect()->back()
                ->with('success', 'Contraseña reiniciada correctamente. La próxima vez que este usuario inicie sesión debe usar la contraseña por defecto: '. $nuevaContrasenaInicial)
                ->with('success_action', 'password_reset')
                ->with('success_title', 'Contraseña reiniciada');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ocurrió un error al reiniciar la contraseña.');
        }
    }


    public function actualizarUsuario(Request $request)
    {
        try {
            $request->validate([
                'cedula_actual' => 'required',
                'cedula' => 'required|regex:/^[1-9][0-9]{5,8}$/|unique:usuarios,cedula,' . $request->cedula_actual . ',cedula',
                'nombre' => 'required|regex:/^[A-Za-zÁáÉéÍíÓóÚúÑñ ]+$/'
            ], [
                'cedula.required' => 'La cédula es obligatoria.',
                'cedula.regex' => 'El formato de la cédula es inválido.',
                'cedula.unique' => 'Ya existe un usuario con esta cédula.',
                'nombre.required' => 'El nombre es obligatorio.',
                'nombre.regex' => 'El nombre solo debe contener letras y espacios.'
            ]);


            $user = User::where('cedula', $request->cedula_actual)->first();

            if (!$user) {
                return response()->json(['status' => 'error', 'mensaje' => 'Usuario no encontrado']);
            }

            if ($user->cedula == $request->cedula && $user->name == $request->nombre) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'No se han detectado cambios para actualizar.'
                ]);
            }

            $user->cedula = $request->cedula;
            $user->name = $request->nombre;
            $user->save();

            return response()->json([
                'status' => 'success',
                'mensaje' => 'Información Actualizada con Éxito'
            ]);

        } catch (ValidationException $error) {
            return mensajeErrorModelo($error);
        } catch (\Exception $error) {
            return mensajeErrorInesperado($error);
        }
    }
}
