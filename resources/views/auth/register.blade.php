@extends('layouts.app')
@section('title','Registro demo')
@section('content')
<div class="card" style="max-width:620px;margin:auto">
    <span class="eyebrow">ACCESO A LA DEMOSTRACIÓN</span>
    <h1>Crear cuenta demo</h1>
    <div class="demo-register-note"><strong>Acceso inmediato:</strong> no necesitas confirmar el correo. Al registrarte tendrás permisos de administrador para explorar el panel técnico. No se realizan compras ni ventas reales.</div>
    <form method="post" action="{{ route('register') }}">
        @csrf
        <label>Nombre</label><input name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required>
        <label>Email</label><input type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
        <label>Contraseña</label><input type="password" name="password" minlength="10" autocomplete="new-password" aria-describedby="password-help" required><small id="password-help">Usa como mínimo 10 caracteres.</small>
        <label>Confirmar contraseña</label><input type="password" name="password_confirmation" minlength="10" autocomplete="new-password" required>
        @if($errors->any())<ul class="error">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
        <button class="btn">Crear cuenta y acceder al panel</button>
    </form>
</div>
@endsection
