<!doctype html>
<html lang="es"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Colegio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>.table{font-size:.85rem}</style>
</head><body class="bg-light"><div class="container py-3">
<div class="d-flex justify-content-between align-items-center mb-2">
<h4 class="m-0">Colegio</h4>
<form method="POST" action="/logout">@csrf<button class="btn btn-sm btn-outline-danger">Salir</button></form>
</div>
@if(session('ok'))<div class="alert alert-success py-2">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="alert alert-danger py-2">{{ $errors->first() }}</div>@endif

<ul class="nav nav-pills mb-3 flex-nowrap overflow-auto" role="tablist">
<li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#t1">Estudiantes</button></li>
<li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#t2">Cursos</button></li>
<li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#t3">Materias</button></li>
<li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#t4">Notas</button></li>
<li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#t5">Asistencia</button></li>
</ul>

<div class="tab-content">

<div class="tab-pane fade show active" id="t1">
<form method="POST" action="/estudiantes" class="card card-body mb-3">@csrf
<input class="form-control mb-2" name="nombre" placeholder="Nombre completo" required>
<input class="form-control mb-2" name="documento" placeholder="Documento" required>
<input class="form-control mb-2" type="date" name="fecha_nacimiento">
<input class="form-control mb-2" name="acudiente" placeholder="Acudiente">
<input class="form-control mb-2" name="telefono" placeholder="Teléfono">
<select class="form-select mb-2" name="curso_id" required>
<option value="">Curso...</option>
@foreach($cursos as $c)<option value="{{ $c->id }}">{{ $c->nombre }} ({{ $c->anio }})</option>@endforeach
</select>
<button class="btn btn-success">Guardar estudiante</button>
</form>
<table class="table table-striped bg-white"><tr><th>Nombre</th><th>Doc.</th><th>Curso</th><th></th></tr>
@foreach($estudiantes as $e)<tr><td>{{ $e->nombre }}</td><td>{{ $e->documento }}</td><td>{{ $e->curso->nombre }}</td>
<td><form method="POST" action="/borrar/estudiante/{{ $e->id }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">X</button></form></td></tr>@endforeach
</table></div>

<div class="tab-pane fade" id="t2">
<form method="POST" action="/cursos" class="card card-body mb-3">@csrf
<input class="form-control mb-2" name="nombre" placeholder="Nombre (ej. 6A)" required>
<input class="form-control mb-2" type="number" name="anio" placeholder="Año (ej. 2026)" required>
<button class="btn btn-success">Guardar curso</button>
</form>
<table class="table table-striped bg-white"><tr><th>Curso</th><th>Año</th><th>Estud.</th><th></th></tr>
@foreach($cursos as $c)<tr><td>{{ $c->nombre }}</td><td>{{ $c->anio }}</td><td>{{ $c->estudiantes_count }}</td>
<td><form method="POST" action="/borrar/curso/{{ $c->id }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">X</button></form></td></tr>@endforeach
</table></div>

<div class="tab-pane fade" id="t3">
<form method="POST" action="/materias" class="card card-body mb-3">@csrf
<input class="form-control mb-2" name="nombre" placeholder="Materia" required>
<input class="form-control mb-2" name="docente" placeholder="Docente">
<button class="btn btn-success">Guardar materia</button>
</form>
<table class="table table-striped bg-white"><tr><th>Materia</th><th>Docente</th><th></th></tr>
@foreach($materias as $m)<tr><td>{{ $m->nombre }}</td><td>{{ $m->docente }}</td>
<td><form method="POST" action="/borrar/materia/{{ $m->id }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">X</button></form></td></tr>@endforeach
</table></div>

<div class="tab-pane fade" id="t4">
<form method="POST" action="/notas" class="card card-body mb-3">@csrf
<select class="form-select mb-2" name="estudiante_id" required><option value="">Estudiante...</option>
@foreach($estudiantes as $e)<option value="{{ $e->id }}">{{ $e->nombre }}</option>@endforeach</select>
<select class="form-select mb-2" name="materia_id" required><option value="">Materia...</option>
@foreach($materias as $m)<option value="{{ $m->id }}">{{ $m->nombre }}</option>@endforeach</select>
<select class="form-select mb-2" name="periodo" required><option value="1">Periodo 1</option><option value="2">Periodo 2</option><option value="3">Periodo 3</option><option value="4">Periodo 4</option></select>
<input class="form-control mb-2" type="number" step="0.1" min="0" max="5" name="valor" placeholder="Nota (0 a 5)" required>
<button class="btn btn-success">Guardar nota</button>
</form>
<table class="table table-striped bg-white"><tr><th>Estudiante</th><th>Materia</th><th>P</th><th>Nota</th><th></th></tr>
@foreach($notas as $n)<tr><td>{{ $n->estudiante->nombre }}</td><td>{{ $n->materia->nombre }}</td><td>{{ $n->periodo }}</td><td>{{ $n->valor }}</td>
<td><form method="POST" action="/borrar/nota/{{ $n->id }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">X</button></form></td></tr>@endforeach
</table></div>

<div class="tab-pane fade" id="t5">
<form method="POST" action="/asistencias" class="card card-body mb-3">@csrf
<select class="form-select mb-2" name="estudiante_id" required><option value="">Estudiante...</option>
@foreach($estudiantes as $e)<option value="{{ $e->id }}">{{ $e->nombre }}</option>@endforeach</select>
<input class="form-control mb-2" type="date" name="fecha" value="{{ date('Y-m-d') }}" required>
<select class="form-select mb-2" name="presente"><option value="1">Presente</option><option value="0">Ausente</option></select>
<button class="btn btn-success">Registrar</button>
</form>
<table class="table table-striped bg-white"><tr><th>Estudiante</th><th>Fecha</th><th>Estado</th><th></th></tr>
@foreach($asistencias as $a)<tr><td>{{ $a->estudiante->nombre }}</td><td>{{ $a->fecha }}</td><td>{{ $a->presente ? 'Presente' : 'Ausente' }}</td>
<td><form method="POST" action="/borrar/asistencia/{{ $a->id }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">X</button></form></td></tr>@endforeach
</table></div>

</div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
