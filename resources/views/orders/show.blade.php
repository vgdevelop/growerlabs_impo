@extends('layouts.storefront')
@section('title',$order->number.' | VG Import')
@section('content')
<section class="section shell">
    <div class="commerce-header"><div><span class="eyebrow">PEDIDO {{ $order->number }}</span><h1>{{ $order->status_label }}</h1><p>Registrado el {{ $order->created_at->format('d/m/Y H:i') }}</p></div><span class="status status-{{ $order->status }}">{{ $order->status_label }}</span></div>
    <div class="checkout-layout">
        <div>
            <div class="commerce-panel"><h2>Artículos</h2>@foreach($order->items as $item)<div class="order-line"><span>{{ $item->quantity }} × {{ $item->product_name }}</span><strong>U$S {{ number_format($item->line_total,2,',','.') }}</strong></div>@endforeach</div>
            <div class="commerce-panel"><h2>Historial</h2><ol class="timeline">@foreach($order->histories->sortByDesc('created_at') as $history)<li><strong>{{ \App\Models\Order::STATUSES[$history->to_status]??$history->to_status }}</strong><span>{{ $history->created_at->format('d/m/Y H:i') }}@if($history->user) · {{ $history->user->name }}@endif</span>@if($history->note)<p>{{ $history->note }}</p>@endif</li>@endforeach</ol></div>
        </div>
        <aside class="order-summary"><h2>Entrega</h2><p>{{ $order->customer_name }}</p><p>{{ $order->shipping_address }} {{ $order->shipping_address_extra }}</p><p>{{ $order->shipping_city }}, {{ $order->shipping_state }}</p><p>{{ $order->shipping_preference }}</p>@if($order->carrier)<hr><p><span>Transportista</span><strong>{{ $order->carrier }}</strong></p><p><span>Seguimiento</span><strong>{{ $order->tracking_number }}</strong></p>@endif<hr><p class="summary-total"><span>Total</span><strong>U$S {{ number_format($order->total,2,',','.') }}</strong></p></aside>
    </div>
</section>
@endsection
