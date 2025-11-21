@extends('layouts.app')
@section('title','Registro')
@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<h2>Registro</h2>
<form method="POST" action="{{ route('register') }}">
@csrf
<div class="mb-3">
<label class="form-label">Nombre</label>
<input class="form-control" name="name" required>
</div>
<div class="mb-3">
<label class="form-label">Correo electrónico</label>
<input type="email" class="form-control" name="email" required>
</div>
<div class="mb-3">
<label class="form-label">Contraseña</label>
<input type="password" class="form-control" name="password" required>
</div>
<div class="mb-3">
<label class="form-label">Confirmar contraseña</label>
<input type="password" class="form-control" name="password_confirmation" required>
</div>
<div class="d-flex gap-2">
<button class="btn btn-success" type="submit">Registrarme</button>
<a href="{{ route('login') }}" class="btn btn-secondary">Cancelar registro</a>
</div>
</form>
</div>
</div>
@endsection