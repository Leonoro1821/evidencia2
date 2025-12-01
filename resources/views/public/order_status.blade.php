@extends('layouts.app')

@section('content')
<div class="container">
  @if(!$order)
    <div class="alert alert-warning">No se encontró un pedido con ese invoice.</div>
  @else
    <h4>Invoice: {{ $order->invoice_number }}</h4>
    <p>Status: {{ $order->status->name ?? 'sin estado' }}</p>

    @if($order->status && $order->status->name === 'entregado')
      <h5>Fotos de entrega</h5>
      @foreach($order->photos->where('type','evidence_delivered') as $photo)
        <img src="{{ asset('storage/'.$photo->path) }}" class="img-fluid mb-2" style="max-width:300px;">
      @endforeach
    @else
      <p>Proceso: {{ $order->status->name ?? '—' }}</p>
      <p>Fecha proceso: {{ $order->in_process_at ?? '—' }}</p>
      <h5>Fotos</h5>
      @foreach($order->photos as $photo)
        <img src="{{ asset('storage/'.$photo->path) }}" class="img-fluid mb-2" style="max-width:200px;">
      @endforeach
    @endif
  @endif
</div>
@endsection