@extends('layouts.app')
@section('content')
<div class="container">
  <a href="{{ route('orders.create') }}" class="btn btn-success mb-3">Crear orden</a>
  <table class="table table-bordered">
    <thead><tr><th>Invoice</th><th>Cliente</th><th>Status</th><th>Acciones</th></tr></thead>
    <tbody>
      @foreach($orders as $order)
        <tr>
          <td>{{ $order->invoice_number }}</td>
          <td>{{ $order->client_name }}</td>
          <td>{{ $order->status->name ?? '' }}</td>
          <td>
            <a href="{{ route('orders.show',$order) }}" class="btn btn-sm btn-primary">Ver</a>
            <a href="{{ route('orders.edit',$order) }}" class="btn btn-sm btn-warning">Editar</a>
            <form action="{{ route('orders.destroy',$order) }}" method="POST" style="display:inline;">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger">Archivar</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $orders->links() }}
</div>
@endsection