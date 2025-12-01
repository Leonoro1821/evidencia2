@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Órdenes archivadas</h3>
  <table class="table table-bordered">
    <thead><tr><th>Invoice</th><th>Cliente</th><th>Eliminado</th><th>Acciones</th></tr></thead>
    <tbody>
      @foreach($orders as $order)
        <tr>
          <td>{{ $order->invoice_number }}</td>
          <td>{{ $order->client_name }}</td>
          <td>{{ $order->deleted_at }}</td>
          <td>
            <form action="{{ route('orders.restore',$order->id) }}" method="POST">
              @csrf
              <button class="btn btn-sm btn-success">Restaurar</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $orders->links() }}
</div>
@endsection