<?php
namespace App\Http\Controllers; use App\Models\Order; use Illuminate\Http\Request; use Illuminate\View\View;
class OrderController extends Controller {public function index(Request $r):View{return view('orders.index',['orders'=>$r->user()->orders()->latest()->paginate(20)]);}public function show(Request $r,Order $order):View{abort_unless($order->user_id===$r->user()->id||$r->user()->is_admin,403);$order->load(['items','histories.user']);return view('orders.show',compact('order'));}}
