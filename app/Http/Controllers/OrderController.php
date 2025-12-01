<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Status;
use App\Models\OrderPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['publicSearch']);
    }

    public function index()
    {
        $orders = Order::orderBy('created_at','desc')->paginate(15);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $statuses = Status::all();
        return view('orders.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'invoice_number'=>'required|unique:orders,invoice_number',
            'client_name'=>'required',
            'description'=>'nullable',
            'status_id'=>'nullable|exists:statuses,id'
        ]);
        $data['user_id'] = auth()->id();
        $order = Order::create($data);
        return redirect()->route('orders.index')->with('success','Order created');
    }

    public function show(Order $order)
    {
        $order->load('photos','status');
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $statuses = Status::all();
        return view('orders.edit', compact('order','statuses'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'client_name'=>'required',
            'description'=>'nullable',
            'status_id'=>'nullable|exists:statuses,id'
        ]);
        $order->update($data);
        return redirect()->route('orders.index')->with('success','Order updated');
    }

    public function changeStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status_id'=>'required|exists:statuses,id',
            'photo'=>'sometimes|image|max:5120',
            'photo_type'=>'nullable|in:evidence_route,evidence_delivered'
        ]);

        $order->status_id = $data['status_id'];

        $status = Status::find($data['status_id']);
        if ($status && $status->name === 'en proceso') {
            $order->in_process_at = now();
        } elseif ($status && $status->name === 'entregado') {
            $order->delivered_at = now();
        }
        $order->save();

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $path = $file->store('orders/'.$order->id,'public');
            OrderPhoto::create([
                'order_id'=>$order->id,
                'type'=> $data['photo_type'] ?? 'evidence_route',
                'path'=>$path,
                'taken_at'=>now()
            ]);
        }

        return back()->with('success','Status updated');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success','Order archived');
    }

    public function archived()
    {
        $orders = Order::onlyTrashed()->orderBy('deleted_at','desc')->paginate(15);
        return view('orders.archived', compact('orders'));
    }

    public function restore($id)
    {
        $order = Order::withTrashed()->findOrFail($id);
        $order->restore();
        return redirect()->route('orders.archived')->with('success','Order restored');
    }

    public function publicSearch(Request $request)
    {
        $invoice = $request->get('invoice');
        $order = Order::where('invoice_number', $invoice)->first();
        return view('public.order_status', compact('order'));
    }
}