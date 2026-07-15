@extends('layouts.storefront')
@section('title','Carrito demo | VG Import')
@section('content')
<section class="section shell">
    <div class="commerce-header"><div><span class="eyebrow">SIMULACIÓN DE COMPRA</span><h1>Carrito demostrativo</h1><p>No se realizará ningún cobro, reserva de mercadería ni venta real.</p></div><a class="btn secondary" href="{{ route('catalog.index',['view'=>'shop']) }}">Seguir explorando</a></div>
    @if($items->isEmpty())
        <div class="empty"><h2>Tu carrito está vacío</h2><p>Agrega productos ficticios para probar el flujo de un pedido.</p></div>
    @else
        <div class="cart-layout"><div class="cart-list">@foreach($items as $item)<article class="cart-row"><div><strong>{{ $item->product->display_name }}</strong><small>{{ $item->product->sku }}</small></div><div>U$S {{ number_format($item->product->price,2,',','.') }}</div><form method="post" action="{{ route('cart.update',$item) }}">@csrf @method('PUT')<input type="number" name="quantity" min="1" max="{{ min(99,$item->product->stock) }}" value="{{ $item->quantity }}"><button class="btn secondary">Actualizar</button></form><strong>U$S {{ number_format($item->line_total,2,',','.') }}</strong><form method="post" action="{{ route('cart.destroy',$item) }}">@csrf @method('DELETE')<button class="link-danger">Eliminar</button></form></article>@endforeach</div><aside class="order-summary"><div class="demo-order-badge">PEDIDO FICTICIO</div><h2>Resumen</h2><p><span>Artículos</span><strong>{{ $items->sum('quantity') }}</strong></p><p><span>Subtotal simulado</span><strong>U$S {{ number_format($total,2,',','.') }}</strong></p><p><span>Pago</span><strong>No se procesa</strong></p><hr><p class="summary-total"><span>Total demo</span><strong>U$S {{ number_format($total,2,',','.') }}</strong></p><a class="btn checkout-btn" href="{{ route('checkout.show') }}">Simular checkout</a></aside></div>
    @endif
</section>
@endsection
