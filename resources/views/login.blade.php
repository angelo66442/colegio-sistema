<!doctype html>
<html lang="es"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Colegio - Ingresar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light"><div class="container" style="max-width:420px">
<h4 class="mt-4">Sistema del colegio</h4>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="/login" class="card card-body">
@csrf
<input class="form-control mb-2" type="email" name="email" placeholder="Correo" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Contraseña" required>
<button class="btn btn-success w-100">Iniciar sesión</button>
</form></div></body></html>
