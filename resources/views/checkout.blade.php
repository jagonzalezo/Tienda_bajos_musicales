@extends('layouts.app')
@section('title','Confirmación de Pago')
@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<h3>Confirmación de Pago</h3>


<div id="purchase-details"></div>


<form id="payment-form">
<div class="mb-3">
<label class="form-label">Nombre en la tarjeta</label>
<input class="form-control" name="card_name" required>
</div>
<div cl