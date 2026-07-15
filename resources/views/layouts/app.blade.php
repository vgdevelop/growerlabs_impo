<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Administración') · VG Import</title>
    <link rel="stylesheet" href="{{ asset('css/commerce.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-admin.css') }}">
</head>
<body>
@auth
<header class="admin-header">
    <div class="wrap admin-topbar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">VG Import <span>Operaciones demo</span></a>
        <div class="admin-user"><span>{{ auth()->user()->name }}</span><a href="{{ route('catalog.index') }}">Ver tienda</a><form method="post" action="{{ route('logout') }}">@csrf<button class="linkbtn">Salir</button></form></div>
    </div>
    <nav class="admin-nav wrap" aria-label="Administración">
        <a href="{{ route('admin.dashboard') }}">Resumen</a>
        <a href="{{ route('admin.orders.index') }}">Pedidos</a>
        <a href="{{ route('admin.products.index') }}">Productos</a>
        <a href="{{ route('admin.categories.index') }}">Categorías</a>
        <a href="{{ route('admin.subcategories.index') }}">Subcategorías</a>
        <a href="{{ route('admin.segments.index') }}">Filtros</a>
        <a href="{{ route('admin.brands.index') }}">Marcas</a>
        <a href="{{ route('admin.providers.index') }}">Proveedores</a>
        <a href="{{ route('admin.customers.index') }}">Clientes</a>
        <a href="{{ route('admin.messages.index') }}">Consultas</a>
        <a href="{{ route('admin.settings.edit') }}">Empresa</a>
    </nav>
</header>
@else
<header class="admin-header guest-header">
    <div class="wrap admin-topbar">
        <a class="admin-brand" href="{{ route('catalog.index') }}">VG Import <span>Digital Commerce Lab</span></a>
        <a class="guest-store-link" href="{{ route('catalog.index') }}">Volver a la tienda</a>
    </div>
</header>
@endauth
<main class="wrap admin-main">
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-error"><strong>Revisa los datos:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
</body>
</html>
