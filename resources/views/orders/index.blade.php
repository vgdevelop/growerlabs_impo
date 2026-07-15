@extends('layouts.storefront')
@section('title','Mis pedidos | VG Import')
@section('content')
<section class="section shell">
    <div class="commerce-header"><div><span class="eyebrow">SEGUIMIENTO</span><h1>Mis pedidos</h1></div></div>
    <div class="orders-grid">
        @forelse($orders as $order)
            <a class="order-card" href="{{ route('orders.show',$order) }}">
                <div><strong>{{ $order->number }}</strong><span class="status status-{{ $order->status }}">{{ $order->status_label }}</span></div>
                <p>{{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->shipping_preference }}</p>
                <strong>U$S {{ number_format($order->total,2,',','.') }}</strong>
            </a>
        @empty
            <div class="empty"><h2>Aún no tienes pedidos</h2></div>
        @endforelse
    </div>
    <div class="catalog-pagination">{{ $orders->links() }}</div>
</section>
@endsection
