@extends('layouts.app')
@section('title','Inicio - Bajos Musicales')
@section('content')
<div class="row">
<div class="col-md-8">
<h1>Bienvenido a Bajos Musicales</h1>
<p>Compra los mejores bajos para tu proyecto musical.</p>
</div>
<div class="col-md-4 text-end">
<a href="{{ route('shop') }}" class="btn btn-primary">Entrar a la tienda</a>
</div>
</div>
@endsection