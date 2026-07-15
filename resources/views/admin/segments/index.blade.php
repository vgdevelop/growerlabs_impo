@extends('layouts.app')
@section('content')
<div class="toolbar"><h1>Filtros de producto</h1><a class="btn" href="{{ route('admin.segments.create') }}">Nuevo filtro</a></div>
<p>Este nivel permite organizar rutas como <strong>Componentes PC → Motherboards → AMD</strong>.</p>
<table><thead><tr><th>Ruta</th><th>Productos</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
@foreach($items as $item)<tr><td>{{ $item->subcategory->category->name }} / {{ $item->subcategory->name }} / <strong>{{ $item->name }}</strong></td><td>{{ $item->products_count }}</td><td>{{ $item->active?'Visible':'Oculto' }}</td><td><a class="btn alt" href="{{ route('admin.segments.edit',$item) }}">Editar</a> <form style="display:inline" method="post" action="{{ route('admin.segments.destroy',$item) }}">@csrf @method('DELETE')<button class="btn danger" onclick="return confirm('¿Eliminar filtro?')">Eliminar</button></form></td></tr>@endforeach
</tbody></table><div class="admin-pagination">{{ $items->links() }}</div>
@endsection
