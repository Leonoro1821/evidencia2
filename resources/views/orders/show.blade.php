@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Order {{ $order->invoice_number }}</h3>
  <p>Cliente: {{ $order->client_name }}</p>
  <p>Status: {{ $order->status->name ?? '' }}</p>

  <h4>Cambiar status</h4>
  <form action="{{ route('orders.changeStatus', $order) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
      <select name="status_id" class="form-control">
        @foreach(\App\Models\Status::all() as $s)
          <option value="{{ $s->id }}" {{ $order->status_id == $s->id ? 'selected':'' }}>{{ $s->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label>Foto de evidencia (opcional)</label>
      <input type="file" name="photo" accept="image/*" capture="environment" class="form-control-file">
      <input type="hidden" name="photo_type" id="photo_type" value="evidence_route">
    </div>

    <button type="submit" class="btn btn-primary">Actualizar</button>
  </form>

  <h4 class="mt-4">Fotos</h4>
  <div class="row">
    @foreach($order->photos as $p)
      <div class="col-md-3">
        <img src="{{ asset('storage/'.$p->path) }}" class="img-fluid mb-2">
        <p>Tipo: {{ $p->type }}</p>
      </div>
    @endforeach
  </div>
</div>
@endsection