<?php

namespace App\Http\Controllers;

use App\Models\Eventos;
use App\Models\Inscripciones;
use App\Models\Ofertas;
use App\Models\Perfil;
use App\Models\Puntos;
use App\Models\Registro;
use App\Models\Satisfaccion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request as RequestFacade;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class AdminPuntosController extends Controller
{
    private function authorizeAccess(bool $write = false): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        $isAdmin = $user->roles->contains('name', 'Administrador')
            || $user->can('rol-listar')
            || $user->can('usuarios-listar');
        $isSupervisor = $user->roles->contains('name', 'Supervisor');

        if ($write && !$isAdmin) {
            abort(403, 'No tienes permisos para modificar Puntos Vive Digital.');
        }

        if (!$isAdmin && !$isSupervisor) {
            abort(403, 'No tienes permisos para acceder a la administración de Puntos Vive Digital.');
        }
    }

    public function index()
    {
        $this->authorizeAccess(false);

        $search = RequestFacade::input('search');
        $estado = RequestFacade::input('estado');

        $allPuntos = Puntos::with(['usuario.roles', 'perfil'])
            ->withCount([
                'registros',
                'ofertas',
                'ofertas as ofertas_activas_count' => fn ($q) => $q->where('estado', 'Activo'),
                'satisfacciones',
                'eventos',
                'inscripciones as inscritos_count' => fn ($q) => $q->whereNotIn('estadoProceso', ['En proceso', 'Rechazado']),
                'inscripciones as certificados_count' => fn ($q) => $q->where('estadoProceso', 'Certificado'),
            ])
            ->orderBy('nombre', 'asc')
            ->get();

        // Resumen global (sin filtros, para KPIs y gráficas comparativas)
        $resumen = [
            'total_puntos' => $allPuntos->count(),
            'puntos_activos' => $allPuntos->filter(fn ($p) => $p->usuario && $p->usuario->estado === 'Activo')->count(),
            'puntos_bloqueados' => $allPuntos->filter(fn ($p) => $p->usuario && $p->usuario->estado === 'Bloqueado')->count(),
            'puntos_sin_usuario' => $allPuntos->filter(fn ($p) => !$p->usuario)->count(),
            'total_registrados' => (int) $allPuntos->sum('registros_count'),
            'total_ofertas' => (int) $allPuntos->sum('ofertas_count'),
            'ofertas_activas' => (int) $allPuntos->sum('ofertas_activas_count'),
            'total_certificados' => (int) $allPuntos->sum('certificados_count'),
            'total_satisfacciones' => (int) $allPuntos->sum('satisfacciones_count'),
        ];

        $comparativa = $allPuntos->map(function ($p) {
            return [
                'id' => $p->id,
                'nombre' => $p->nombre,
                'code' => $p->code,
                'estado' => $p->usuario ? $p->usuario->estado : 'Sin operador',
                'registros' => (int) $p->registros_count,
                'ofertas' => (int) $p->ofertas_count,
                'certificados' => (int) $p->certificados_count,
                'satisfacciones' => (int) $p->satisfacciones_count,
            ];
        })->values();

        // Listado filtrado para la tabla
        $puntosFiltrados = $allPuntos->filter(function ($p) use ($search, $estado) {
            if ($search) {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower(implode(' ', [
                    $p->nombre ?? '',
                    $p->code ?? '',
                    $p->direccion ?? '',
                    $p->sector ?? '',
                    $p->identificador_politicas ?? '',
                    $p->usuario->name ?? '',
                    $p->usuario->email ?? '',
                ]));
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }

            if ($estado) {
                if ($estado === 'Sin operador') {
                    return !$p->usuario;
                }
                return $p->usuario && $p->usuario->estado === $estado;
            }

            return true;
        })->values();

        return Inertia::render('AdminPuntos/Index', [
            'puntos' => $puntosFiltrados,
            'resumen' => $resumen,
            'comparativa' => $comparativa,
            'filters' => [
                'search' => $search ?? '',
                'estado' => $estado ?? '',
            ],
        ]);
    }

    public function show($id)
    {
        $this->authorizeAccess(false);

        $punto = Puntos::with(['usuario.roles', 'perfil'])->findOrFail($id);

        $totalRegistrados = Registro::where('id_puntos', $punto->id)->count();
        $ciudadanosUnicos = Registro::where('id_puntos', $punto->id)->distinct('identificacion')->count('identificacion');
        $registrosMesActual = Registro::where('id_puntos', $punto->id)
            ->where('created_at', '>=', Carbon::now()->startOfMonth())
            ->count();

        $ofertas = Ofertas::where('id_puntos', $punto->id)
            ->withCount([
                'inscripciones as total_inscritos' => fn ($q) => $q->whereNotIn('estadoProceso', ['En proceso', 'Rechazado']),
                'inscripciones as certificados_count' => fn ($q) => $q->where('estadoProceso', 'Certificado'),
            ])
            ->latest('created_at')
            ->get();

        $ofertasIds = $ofertas->pluck('id');

        $inscripcionesStats = [
            'certificados' => Inscripciones::whereIn('id_oferta', $ofertasIds)->where('estadoProceso', 'Certificado')->count(),
            'inscritos' => Inscripciones::whereIn('id_oferta', $ofertasIds)->where('estadoProceso', 'Inscrito')->count(),
            'no_certificados' => Inscripciones::whereIn('id_oferta', $ofertasIds)->where('estadoProceso', 'No certificado')->count(),
            'en_proceso' => Inscripciones::whereIn('id_oferta', $ofertasIds)->where('estadoProceso', 'En proceso')->count(),
            'rechazados' => Inscripciones::whereIn('id_oferta', $ofertasIds)->where('estadoProceso', 'Rechazado')->count(),
        ];

        $ofertasPorEstado = $ofertas->groupBy('estado')->map->count();

        // Evolución mensual de registros (últimos 6 meses)
        $inicioSeisMeses = Carbon::now()->subMonths(5)->startOfMonth();
        $fechasRegistros = Registro::where('id_puntos', $punto->id)
            ->where('created_at', '>=', $inicioSeisMeses)
            ->pluck('created_at');

        $mesesNombres = [
            1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic',
        ];

        $registrosPorMes = [];
        for ($i = 5; $i >= 0; $i--) {
            $mes = Carbon::now()->subMonths($i);
            $clave = $mes->format('Y-m');
            $registrosPorMes[$clave] = [
                'label' => $mesesNombres[(int) $mes->format('n')] . ' ' . $mes->format('Y'),
                'total' => 0,
            ];
        }
        foreach ($fechasRegistros as $fecha) {
            if (!$fecha) {
                continue;
            }
            $clave = Carbon::parse($fecha)->format('Y-m');
            if (isset($registrosPorMes[$clave])) {
                $registrosPorMes[$clave]['total']++;
            }
        }

        // Distribución por tipo de servicio
        $servicios = Registro::where('id_puntos', $punto->id)
            ->select('tipo_servicio', DB::raw('COUNT(*) as total'))
            ->groupBy('tipo_servicio')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->tipo_servicio ?: 'Sin especificar',
                'total' => (int) $row->total,
            ]);

        // Distribución por género
        $generos = Registro::where('id_puntos', $punto->id)
            ->select('genero', DB::raw('COUNT(*) as total'))
            ->groupBy('genero')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->genero ?: 'Sin especificar',
                'total' => (int) $row->total,
            ]);

        // Promedios de satisfacción (escala 1-4: Mala=1, Regular=2, Buena=3, Muy buena=4)
        $encuestas = Satisfaccion::where('id_punto', $punto->id)->get();
        $scoreMap = [
            'mala' => 1,
            'regular' => 2,
            'buena' => 3,
            'muy buena' => 4,
            '1' => 1,
            '2' => 2,
            '3' => 3,
            '4' => 4,
            '5' => 4,
        ];
        $dimensiones = [
            'velocidad_internet' => 'Velocidad de internet',
            'disponibilidad_equipos' => 'Disponibilidad equipos',
            'funcionamiento_equipos' => 'Funcionamiento equipos',
            'capacidad_administrador' => 'Capacidad administrador',
            'amabilidad_administrador' => 'Amabilidad administrador',
            'publicidad_servicios' => 'Publicidad servicios',
        ];
        $satisfaccionPromedios = [];
        foreach ($dimensiones as $campo => $etiqueta) {
            $valores = $encuestas->map(function ($e) use ($campo, $scoreMap) {
                $raw = mb_strtolower(trim((string) ($e->{$campo} ?? '')));
                return $scoreMap[$raw] ?? null;
            })->filter();

            $avg = $valores->count() > 0 ? round($valores->avg(), 2) : 0;
            $satisfaccionPromedios[] = [
                'label' => $etiqueta,
                'promedio' => $avg,
                'porcentaje' => $valores->count() > 0 ? round(($avg / 4) * 100, 1) : 0,
            ];
        }

        $eventosCount = Eventos::where('id_puntos', $punto->id)->count();
        $ultimosRegistros = Registro::where('id_puntos', $punto->id)
            ->latest('created_at')
            ->limit(8)
            ->get(['id', 'nombres', 'apellidos', 'identificacion', 'tipo_servicio', 'genero', 'created_at']);

        return Inertia::render('AdminPuntos/Show', [
            'punto' => $punto,
            'kpis' => [
                'total_registrados' => $totalRegistrados,
                'ciudadanos_unicos' => $ciudadanosUnicos,
                'registros_mes_actual' => $registrosMesActual,
                'total_ofertas' => $ofertas->count(),
                'ofertas_activas' => $ofertas->where('estado', 'Activo')->count(),
                'total_inscritos' => $inscripcionesStats['certificados'] + $inscripcionesStats['inscritos'] + $inscripcionesStats['no_certificados'],
                'certificados' => $inscripcionesStats['certificados'],
                'total_satisfacciones' => $encuestas->count(),
                'total_eventos' => $eventosCount,
            ],
            'charts' => [
                'registros_por_mes' => array_values($registrosPorMes),
                'servicios' => $servicios,
                'generos' => $generos,
                'inscripciones' => $inscripcionesStats,
                'ofertas_por_estado' => $ofertasPorEstado,
                'satisfaccion' => $satisfaccionPromedios,
            ],
            'ofertas_recientes' => $ofertas->take(8)->values(),
            'ultimos_registros' => $ultimosRegistros,
        ]);
    }

    public function create()
    {
        $this->authorizeAccess(true);

        $usuarios = User::with('roles')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'estado']);

        $assignedUserIds = Puntos::whereNotNull('id_user')->pluck('id_user')->toArray();

        $usuariosOpciones = $usuarios->map(function ($u) use ($assignedUserIds) {
            return [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'estado' => $u->estado,
                'roles' => $u->roles->pluck('name')->values(),
                'asignado' => in_array($u->id, $assignedUserIds),
            ];
        });

        return Inertia::render('AdminPuntos/Create', [
            'usuarios' => $usuariosOpciones,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeAccess(true);

        $modoUsuario = $request->input('modo_usuario', 'nuevo');

        $rules = [
            'nombre' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:puntos_vivedigital,code'],
            'direccion' => ['required', 'string', 'max:255'],
            'sector' => ['required', 'string', 'max:100'],
            'identificador_politicas' => ['nullable', 'string', 'max:100'],
            'modo_usuario' => ['required', Rule::in(['nuevo', 'existente'])],
            // Datos opcionales del perfil inicial
            'perfil_descripcion' => ['nullable', 'string', 'max:300'],
            'perfil_telefono' => ['nullable', 'string', 'max:15'],
            'perfil_celular' => ['nullable', 'string', 'max:15'],
            'perfil_email' => ['nullable', 'string', 'email', 'max:150'],
            'perfil_instagram' => ['nullable', 'string', 'max:100'],
            'perfil_facebook' => ['nullable', 'string', 'max:100'],
            'perfil_twitter' => ['nullable', 'string', 'max:100'],
        ];

        if ($modoUsuario === 'nuevo') {
            $rules['user_name'] = ['required', 'string', 'max:255'];
            $rules['user_email'] = ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'];
            $rules['user_password'] = ['required', 'confirmed', Rules\Password::defaults()];
            $rules['user_estado'] = ['required', Rule::in(['Activo', 'Bloqueado'])];
        } else {
            $rules['id_user'] = ['required', 'exists:users,id'];
        }

        $validated = $request->validate($rules);

        $punto = DB::transaction(function () use ($validated, $modoUsuario) {
            if ($modoUsuario === 'nuevo') {
                $user = User::create([
                    'name' => $validated['user_name'],
                    'email' => $validated['user_email'],
                    'password' => Hash::make($validated['user_password']),
                    'estado' => $validated['user_estado'],
                ]);

                if (Role::where('name', 'Punto')->exists()) {
                    $user->syncRoles(['Punto']);
                }

                $userId = $user->id;
            } else {
                $userId = $validated['id_user'];
            }

            $punto = Puntos::create([
                'nombre' => $validated['nombre'],
                'direccion' => $validated['direccion'],
                'sector' => $validated['sector'],
                'code' => trim($validated['code']),
                'identificador_politicas' => ($validated['identificador_politicas'] ?? null) ?: trim($validated['code']),
                'id_user' => $userId,
            ]);

            Perfil::create([
                'id_punto' => $punto->id,
                'descripcion' => ($validated['perfil_descripcion'] ?? null) ?: 'Centro Tecnológico Vive Digital - Alcaldía de Pereira',
                'telefono' => ($validated['perfil_telefono'] ?? null) ?: '0',
                'celular' => ($validated['perfil_celular'] ?? null) ?: '0',
                'email' => ($validated['perfil_email'] ?? null) ?: ($validated['user_email'] ?? 'NA'),
                'instagram' => ($validated['perfil_instagram'] ?? null) ?: 'NA',
                'facebook' => ($validated['perfil_facebook'] ?? null) ?: 'NA',
                'twitter' => ($validated['perfil_twitter'] ?? null) ?: 'NA',
                'banner' => 'NA',
            ]);

            return $punto;
        });

        return redirect()
            ->route('admin.puntos.show', $punto->id)
            ->with('success', 'Punto Vive Digital creado y configurado exitosamente.');
    }

    public function edit($id)
    {
        $this->authorizeAccess(true);

        $punto = Puntos::with(['usuario.roles', 'perfil'])->findOrFail($id);

        $assignedOtherUserIds = Puntos::whereNotNull('id_user')
            ->where('id', '!=', $punto->id)
            ->pluck('id_user')
            ->toArray();

        $usuarios = User::with('roles')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'estado'])
            ->map(function ($u) use ($assignedOtherUserIds) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'estado' => $u->estado,
                    'roles' => $u->roles->pluck('name')->values(),
                    'asignado_otro' => in_array($u->id, $assignedOtherUserIds),
                ];
            });

        return Inertia::render('AdminPuntos/Edit', [
            'punto' => $punto,
            'usuarios' => $usuarios,
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->authorizeAccess(true);

        $punto = Puntos::with(['usuario', 'perfil'])->findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('puntos_vivedigital', 'code')->ignore($punto->id)],
            'direccion' => ['required', 'string', 'max:255'],
            'sector' => ['required', 'string', 'max:100'],
            'identificador_politicas' => ['nullable', 'string', 'max:100'],
            'id_user' => ['nullable', 'exists:users,id'],
            'estado_operador' => ['nullable', Rule::in(['Activo', 'Bloqueado'])],
            'perfil_descripcion' => ['nullable', 'string', 'max:300'],
            'perfil_telefono' => ['nullable', 'string', 'max:15'],
            'perfil_celular' => ['nullable', 'string', 'max:15'],
            'perfil_email' => ['nullable', 'string', 'max:150'],
            'perfil_instagram' => ['nullable', 'string', 'max:100'],
            'perfil_facebook' => ['nullable', 'string', 'max:100'],
            'perfil_twitter' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($punto, $validated) {
            $punto->update([
                'nombre' => $validated['nombre'],
                'code' => trim($validated['code']),
                'direccion' => $validated['direccion'],
                'sector' => $validated['sector'],
                'identificador_politicas' => $validated['identificador_politicas'] ?? $punto->identificador_politicas,
                'id_user' => $validated['id_user'] ?: null,
            ]);

            if (!empty($validated['id_user']) && !empty($validated['estado_operador'])) {
                $operador = User::find($validated['id_user']);
                if ($operador) {
                    $operador->estado = $validated['estado_operador'];
                    $operador->save();
                }
            }

            $perfilData = [
                'descripcion' => ($validated['perfil_descripcion'] ?? null) ?: 'Centro Tecnológico Vive Digital - Alcaldía de Pereira',
                'telefono' => ($validated['perfil_telefono'] ?? null) ?: '0',
                'celular' => ($validated['perfil_celular'] ?? null) ?: '0',
                'email' => ($validated['perfil_email'] ?? null) ?: 'NA',
                'instagram' => ($validated['perfil_instagram'] ?? null) ?: 'NA',
                'facebook' => ($validated['perfil_facebook'] ?? null) ?: 'NA',
                'twitter' => ($validated['perfil_twitter'] ?? null) ?: 'NA',
            ];

            if ($punto->perfil) {
                $punto->perfil->update($perfilData);
            } else {
                Perfil::create(array_merge($perfilData, [
                    'id_punto' => $punto->id,
                    'banner' => 'NA',
                ]));
            }
        });

        return redirect()
            ->route('admin.puntos.edit', $punto->id)
            ->with('success', 'Punto Vive Digital actualizado exitosamente.');
    }

    public function toggleEstado($id)
    {
        $this->authorizeAccess(true);

        $punto = Puntos::with('usuario')->findOrFail($id);

        if (!$punto->usuario) {
            return redirect()->back()->withErrors([
                'estado' => 'Este punto no tiene un usuario operador asignado.',
            ]);
        }

        $punto->usuario->estado = $punto->usuario->estado === 'Activo' ? 'Bloqueado' : 'Activo';
        $punto->usuario->save();

        return redirect()->back()->with(
            'success',
            'Estado del operador actualizado a ' . $punto->usuario->estado . '.'
        );
    }
}
