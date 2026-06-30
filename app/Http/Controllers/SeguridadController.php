<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CambiarContrasenaRequest;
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
use Illuminate\Database\Eloquent\Builder;

class SeguridadController extends Controller
{
    private $seccion;
    private $scripts;

    public function __construct()
    {
        $this->seccion = "seguridad";
        $this->scripts = asset("js/seguridad.js");
    }

    // ===================== GESTIÓN DE CUENTA =====================
    public function AutentificarUsuario()
    {
        $vistaActiva = "gestionar_cuenta";
        return view("seguridad.gestionar_cuenta", [
            "vistaActiva" => $vistaActiva,
            "seccion"     => $this->seccion,
            "scripts"     => $this->scripts,
        ]);
    }

    public function validarGestionCuentaAjax(Request $request)
    {
        $request->validate(['currentPassword' => 'required']);
        $user = Auth::user();

        if (!Hash::check($request->input('currentPassword'), $user->password)) {
            return response()->json(['status' => 'error', 'message' => 'La contraseña ingresada es incorrecta.']);
        }

        $request->session()->put('gestionar_cuenta_validado', true);
        return response()->json(['status' => 'success', 'redirect_url' => route('seguridad.opciones_gestionar_cuenta')]);
    }

    public function mostrarOpcionesGestionarCuenta(Request $request)
    {
        if (!$request->session()->has('gestionar_cuenta_validado')) {
            return redirect()->route('seguridad.gestionar_cuenta');
        }
        session()->forget('gestionar_cuenta_validado');
        $request->session()->put('opciones_validado', true);
        $vistaActiva = "gestionar_cuenta";
        return response(view("seguridad.opciones_gestionar_cuenta", [
            "vistaActiva" => $vistaActiva,
            "seccion"     => $this->seccion,
            "scripts"     => $this->scripts,
        ]))->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function mostrarCambiarContrasenaVista(Request $request)
    {
        if (!$request->session()->has('opciones_validado')) {
            return redirect()->route('seguridad.gestionar_cuenta');
        }
        session()->forget('opciones_validado');
        $vistaActiva = "cambiar_contrasena";
        return response(view("seguridad.cambiar_contrasena", [
            "vistaActiva" => $vistaActiva,
            "seccion"     => $this->seccion,
            "scripts"     => $this->scripts,
        ]))->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function mostrarActualizarPreguntasSeguridadVista(Request $request)
    {
        if (!$request->session()->has('opciones_validado')) {
            return redirect()->route('seguridad.gestionar_cuenta');
        }
        session()->forget('opciones_validado');
        $vistaActiva = "cambiar_preguntas";
        $preguntasSeguridad = PreguntaSeguridad::all();
        $preguntasUsuario = RespuestaSeguridadUsuario::where('usuario_cedula', Auth::id())->with('pregunta')->get();
        return response(view("seguridad.cambiar_preguntas_seguridad", [
            "vistaActiva"        => $vistaActiva,
            "seccion"            => $this->seccion,
            "scripts"            => $this->scripts,
            "preguntasSeguridad" => $preguntasSeguridad,
            "preguntasUsuario"   => $preguntasUsuario,
        ]))->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function cambiarContrasena(CambiarContrasenaRequest $request)
    {
        $user = Auth::user();
        $currentPasswordInput = $request->input('currentPassword');

        if (empty($currentPasswordInput)) {
            throw ValidationException::withMessages([
                'currentPassword' => ['La contraseña actual es requerida para continuar.'],
            ]);
        }

        if (!Hash::check($currentPasswordInput, $user->password)) {
            throw ValidationException::withMessages([
                'currentPassword' => ['La contraseña actual es incorrecta.'],
            ]);
        }

        $user->password = $request->input('newPassword');
        $user->save();

        return response()->json([
            'status'       => 'success',
            'message'      => '¡La has cambiado exitosamente!',
            'redirect_url' => route('seguridad.gestionar_cuenta'),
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
            'orden1' => 'required_if:cambiar_pregunta_1,on|integer|min:1|max:3',
            'orden2' => 'required_if:cambiar_pregunta_2,on|integer|min:1|max:3',
            'orden3' => 'required_if:cambiar_pregunta_3,on|integer|min:1|max:3',
        ], [
            'different'   => 'Debes seleccionar preguntas diferentes.',
            'required_if' => 'Debes proporcionar una respuesta si deseas cambiar esta pregunta.',
        ]);

        for ($i = 1; $i <= 3; $i++) {
            $cambiarPregunta = $request->input('cambiar_pregunta_' . $i);
            $preguntaId = $request->input('pregunta' . $i);
            $respuesta = $request->input('respuesta' . $i);
            $orden = $request->input('orden' . $i);

            if ($cambiarPregunta === 'on' && $preguntaId && $respuesta && $orden) {
                $respuestaExistente = RespuestaSeguridadUsuario::where('usuario_cedula', $user->cedula)
                    ->where('orden', $orden)
                    ->first();

                if ($respuestaExistente) {
                    $respuestaExistente->pregunta_id = $preguntaId;
                    $respuestaExistente->respuesta_hash = Hash::make($respuesta);
                    $respuestaExistente->save();
                } else {
                    RespuestaSeguridadUsuario::create([
                        'usuario_cedula' => $user->cedula,
                        'pregunta_id'    => $preguntaId,
                        'respuesta_hash' => Hash::make($respuesta),
                        'orden'          => $orden,
                    ]);
                }
            }
        }

        return response()->json([
            'success'      => true,
            'message'      => 'Preguntas de seguridad actualizadas exitosamente.',
            'redirect_url' => route('seguridad.gestionar_cuenta'),
        ]);
    }

    // ===================== CREAR USUARIO =====================
    public function crearUsuario()
    {
        $vistaActiva = "crear_usuario";
        $roles = Role::all();
        return view("seguridad.crear_usuario", [
            "vistaActiva" => $vistaActiva,
            "roles"       => $roles,
            "seccion"     => $this->seccion,
            "scripts"     => $this->scripts,
        ]);
    }

    private function generarContrasenaInicial($cedula, $nombre)
    {
        $cedulaLimpia = preg_replace('/[^0-9]/', '', $cedula);
        $nombreLimpio = strtolower(str_replace(' ', '', $nombre));
        $primeras3letras = substr($nombreLimpio, 0, 3);
        $ultimos4digitos = substr($cedulaLimpia, -4);
        return $primeras3letras . $ultimos4digitos . '!';
    }

    public function procesarCrearUsuario(Request $request)
    {
        try {
            $request->validate([
                'cedula'       => 'required|numeric|digits_between:7,8|unique:usuarios,cedula',
                'nombreCompleto' => 'required|string|max:100',
                'id_rol'       => 'required|exists:roles,id_rol',
            ], [
                'cedula.digits_between' => 'La cédula debe tener 7 u 8 dígitos numéricos.',
                'cedula.unique'         => 'Ya existe un usuario con esta cédula.',
            ]);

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
                'status'  => 'success',
                'mensaje' => 'La primera vez que inicie sesión, use la contraseña por defecto: ' . $contrasenaInicial,
                'usuario' => "usuario"
            ]);

        } catch (ValidationException $error) {
            return mensajeErrorModelo($error);
        } catch (\Exception $error) {
            return mensajeErrorInesperado($error);
        }
    }

    public function buscarUsuario(Request $request)
    {
        $vistaActiva = "buscar_usuario";
        $cedula = $request->query('cedula');
        return view("seguridad.buscar_usuario", [
            "vistaActiva" => $vistaActiva,
            "seccion"     => $this->seccion,
            "scripts"     => $this->scripts,
            "cedula"      => $cedula,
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
            'vistaActiva'    => $vistaActiva,
            'seccion'        => $seccion,
            'usuarios'       => $usuarios,
            'ordenarPor'     => $ordenarPor,
            'ordenDireccion' => $ordenDireccion,
        ]);
    }

    public function mostrarLogsRutas(Request $request)
    {
        $rules = [
            'usuario'      => 'nullable|string|min:2|max:60',
            'ruta'         => 'nullable|string|min:3|max:150',
            'fecha_desde'  => 'nullable|date|before_or_equal:fecha_hasta',
            'fecha_hasta'  => 'nullable|date|after_or_equal:fecha_desde',
        ];

        $messages = [
            'usuario.min' => 'El filtro de Usuario debe contener al menos 2 caracteres.',
            'usuario.max' => 'El filtro de Usuario no debe exceder los 60 caracteres.',
            'ruta.min'    => 'El filtro de Ruta debe contener al menos 3 caracteres.',
            'ruta.max'    => 'El filtro de Ruta no debe exceder los 150 caracteres.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $logs = RouteLog::query()->with('usuario');

        if ($request->filled('usuario')) {
            $searchTerm = $request->usuario;
            $logs->whereHas('usuario', function (Builder $query) use ($searchTerm) {
                $query->where('name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('cedula', 'like', '%' . $searchTerm . '%');
            });
        }

        if ($request->filled('rol')) {
            $roleId = $request->rol;
            $logs->whereHas('usuario', function (Builder $query) use ($roleId) {
                $query->where('id_rol', $roleId);
            });
        }

        if ($request->filled('ruta')) {
            $logs->where('route_path', 'like', '%' . $request->ruta . '%');
        }

        if ($request->filled(['fecha_desde', 'fecha_hasta'])) {
            $fechaDesde = $request->fecha_desde;
            $fechaHasta = $request->fecha_hasta;
            $logs->whereBetween('created_at', [
                $fechaDesde . ' 00:00:00',
                $fechaHasta . ' 23:59:59',
            ]);
        }

        $logs = $logs->latest()->paginate(15)->withQueryString();

        $usuarios = User::all(['cedula', 'name'])->sortBy('name');
        $roles = Role::all(['id_rol', 'nombre'])->sortBy('nombre');

        return view('seguridad.auditoria_de_acceso', [
            'vistaActiva' => 'auditoria_de_acceso',
            'seccion'     => $this->seccion,
            "scripts"     => $this->scripts,
            'logs'        => $logs,
            'usuarios'    => $usuarios,
            'roles'       => $roles,
        ]);
    }

    // ===================== RESTAURAR SISTEMA =====================
    public function restaurarSistema()
    {
        $vistaActiva = 'restaurar_sistema';
        return view('seguridad.restaurar_sistema', [
            'vistaActiva' => $vistaActiva,
            'seccion'     => $this->seccion,
            'scripts'     => $this->scripts,
        ]);
    }

    public function confirmarRestaurarSistema(Request $request)
    {
        if ($request->isMethod('post')) {
            if (!$request->boolean('confirmar')) {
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
            })->sortByDesc('modified_at')->values();

        return view('seguridad.restaurar_sistema_confirmacion', [
            'vistaActiva' => $vistaActiva,
            'items'       => $items,
            'seccion'     => $this->seccion,
            'scripts'     => $this->scripts,
        ]);
    }

    function humanSize(int $bytes): string
    {
        $u = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        $v = $bytes;
        while ($v >= 1024 && $i < count($u) - 1) {
            $v /= 1024;
            $i++;
        }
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

        $mysql = env('MYSQL_BIN', 'C:\xampp\mysql\bin\mysql.exe');
        $host  = env('DB_HOST', '127.0.0.1');
        $port  = env('DB_PORT', 3306);
        $db    = env('DB_DATABASE', 'escuela');
        $user  = env('DB_USERNAME', 'root');
        $pass  = env('DB_PASSWORD', '');

        $parts = [
            '"' . $mysql . '"',
            '--host=' . $host,
            '--port=' . (string)$port,
            '--user=' . ($user ?: 'root'),
            $db,
        ];
        if ($pass !== '') {
            $parts[] = '--password=' . escapeshellarg($pass);
        }

        $cmd = implode(' ', $parts) . ' < ' . escapeshellarg($dump);
        $lines = [];
        $code  = 0;
        exec($cmd . ' 2>&1', $lines, $code);

        if ($code !== 0) {
            return back()->with('error', "Error al restaurar (code {$code}):\n" . implode("\n", $lines));
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth.login');
    }

    // ===================== GESTIÓN DE USUARIOS (EDITAR/VER) =====================
    public function search(Request $request)
    {
        $cedula = $request->get("cedula");
        if ($cedula) {
            $user = User::where("cedula", $cedula)->first();
            if ($user) {
                return redirect()->route("seguridad.edit", ["cedula" => $cedula]);
            } else {
                return redirect()->route("seguridad.search")->with("error", "No existe ningún usuario con la cédula {$cedula}");
            }
        }
        $seccion = "seguridad";
        $vistaActiva = "buscarUsuario";
        return view("seguridad.buscar_usuario", compact("seccion", "vistaActiva"));
    }

    /**
     * Muestra los detalles de un usuario (ver, desactivar, reiniciar contraseña)
     * 
     * @param string $cedula
     * @return \Illuminate\View\View
     */
    public function edit($cedula)
    {
        $user = User::where("cedula", $cedula)->first();
        
        if (!$user) {
            return redirect()->route("seguridad.search")->with("error", "No existe ningún usuario con la cédula {$cedula}");
        }
        
        $rol = Role::where("id_rol", $user->id_rol)->first()->nombre;
        $vistaActiva = "ver_usuario";
        
        return view("seguridad.ver_usuario", [
            "vistaActiva" => $vistaActiva,
            "seccion"     => $this->seccion,
            "scripts"     => $this->scripts,
            "user"        => $user,
            "rol"         => $rol,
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
        $nuevaContrasenaInicial = $this->generarContrasenaInicial($user->cedula, $user->name);
        try {
            DB::transaction(function () use ($user, $nuevaContrasenaInicial) {
                $user->password = $nuevaContrasenaInicial;
                $user->save();
                RespuestaSeguridadUsuario::where('usuario_cedula', $user->cedula)->delete();
            });
            return redirect()->back()
                ->with('success', 'Contraseña reiniciada correctamente. La próxima vez que este usuario inicie sesión debe usar la contraseña por defecto: ' . $nuevaContrasenaInicial)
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
                'cedula_actual' => 'required|exists:usuarios,cedula',
                'cedula'        => 'required|numeric|digits_between:7,8|unique:usuarios,cedula,' . $request->cedula_actual . ',cedula',
                'nombre'        => 'required|regex:/^[A-Za-zÁáÉéÍíÓóÚúÑñ ]+$/'
            ], [
                'cedula.digits_between' => 'La cédula debe tener 7 u 8 dígitos numéricos.',
                'cedula.unique'         => 'Ya existe un usuario con esta cédula.',
                'nombre.regex'          => 'El nombre solo debe contener letras y espacios.'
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