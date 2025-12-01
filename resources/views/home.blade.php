@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Buscar pedido por invoice #</h3>
  <form action="{{ route('public.search') }}" method="GET">
    <input type="text" name="invoice" placeholder="Ej: INV123" required>
    <button type="submit" class="btn btn-primary">Buscar</button>
  </form>
</div>
@endsection