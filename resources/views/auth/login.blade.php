@extends('layouts.app')
@section('title','Iniciar sesión')
@section('content')
<div class="row justify-content-center">
<div class="col-md-5">
<h2>Iniciar sesión</h2>
<form method="POST" action="{{ route('login') }}">
@csrf
<div class="mb-3">
<label class="form-label">Usuario (correo)</label>
<input type="email" class="form-control" name="email" required>
</div>
<div class="mb-3">
<label class="form-label">Contraseña</label>
<input type="password" class="form-control" name="password" required>
</div>
<div class="d-flex gap-2">
<button class="btn btn-primary" type="submit">Iniciar sesión</button>
<a href="{{ route('register') }}" class="btn btn-link">Registrarme</a>
</div>
</form>
</div>
</div>
@endsection