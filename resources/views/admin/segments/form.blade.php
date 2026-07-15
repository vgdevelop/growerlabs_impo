@extends('layouts.app')
@section('content')
<div class="card"><h1>{{ $item->exists?'Editar':'Crear' }} filtro</h1><form method="post" action="{{ $item->exists?route('admin.segments.update',$item):route('admin.segments.store') }}">@csrf @if($item->exists)@method('PUT')@endif
<label>Categoría / subcategoría</label><select name="subcategory_id" required><option value="">Seleccionar…</option>@foreach($subcategories as $s)<option value="{{ $s->id }}" @selected(old('subcategory_id',$item->subcategory_id)==$s->id)>{{ $s->category->name }} / {{ $s->name }}</option>@endforeach</select>
<label>Nombre del filtro</label><input name="name" value="{{ old('name',$item->name) }}" placeholder="AMD, Intel, NVIDIA, DDR5…" required><label>Slug (opcional)</label><input name="slug" value="{{ old('slug',$item->slug) }}"><label>Descripción</label><textarea name="description" rows="4">{{ old('description',$item->description) }}</textarea><label>Posición</label><input type="number" min="0" name="position" value="{{ old('position',$item->position??0) }}"><p><label><input type="checkbox" name="active" value="1" @checked(old('active',$item->exists?$item->active:true))> Visible</label></p>
@if($errors->any())<ul class="error">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif<button class="btn">Guardar</button></form></div>
@endsection
