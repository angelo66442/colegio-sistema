<?php
namespace App\Http\Controllers;

use App\Models\{Curso, Estudiante, Materia, Nota, Asistencia};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ColegioController extends Controller
{
    public function loginForm() { return view('login'); }

    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($c)) {
            $r->session()->regenerate();
            return redirect('/colegio');
        }
        return back()->withErrors(['email' => 'Datos incorrectos']);
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }

    public function index()
    {
        return view('colegio', [
            'cursos' => Curso::withCount('estudiantes')->get(),
            'estudiantes' => Estudiante::with('curso')->orderBy('nombre')->get(),
            'materias' => Materia::all(),
            'notas' => Nota::with(['estudiante', 'materia'])->latest()->take(50)->get(),
            'asistencias' => Asistencia::with('estudiante')->latest('fecha')->take(50)->get(),
        ]);
    }

    public function curso(Request $r)
    {
        Curso::create($r->validate(['nombre' => 'required', 'anio' => 'required|integer']));
        return back()->with('ok', 'Curso creado');
    }

    public function materia(Request $r)
    {
        Materia::create($r->validate(['nombre' => 'required', 'docente' => 'nullable']));
        return back()->with('ok', 'Materia creada');
    }

    public function estudiante(Request $r)
    {
        Estudiante::create($r->validate([
            'nombre' => 'required',
            'documento' => 'required|unique:estudiantes',
            'fecha_nacimiento' => 'nullable|date',
            'acudiente' => 'nullable',
            'telefono' => 'nullable',
            'curso_id' => 'required|exists:cursos,id',
        ]));
        return back()->with('ok', 'Estudiante creado');
    }

    public function nota(Request $r)
    {
        Nota::create($r->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'materia_id' => 'required|exists:materias,id',
            'periodo' => 'required|integer|between:1,4',
            'valor' => 'required|numeric|between:0,5',
        ]));
        return back()->with('ok', 'Nota guardada');
    }

    public function asistencia(Request $r)
    {
        $d = $r->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'fecha' => 'required|date',
            'presente' => 'required|boolean',
        ]);
        Asistencia::create($d);
        return back()->with('ok', 'Asistencia registrada');
    }

    public function borrar($tipo, $id)
    {
        $m = ['curso' => Curso::class, 'estudiante' => Estudiante::class, 'materia' => Materia::class, 'nota' => Nota::class, 'asistencia' => Asistencia::class];
        abort_unless(isset($m[$tipo]), 404);
        $m[$tipo]::findOrFail($id)->delete();
        return back()->with('ok', 'Eliminado');
    }
}
