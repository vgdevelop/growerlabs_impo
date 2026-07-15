@extends('layouts.app') @section('title','Ingresar') @section('content')
<div class="card" style="max-width:520px;margin:auto"><h1>Ingresar</h1><form method="post" action="{{ route('login') }}">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<p class="error">{{ $message }}</p>@enderror
<label>Contraseña</label><input type="password" name="password" required><label><input type="checkbox" name="remember"> Recordarme</label><br><br><button class="btn">Ingresar</button></form></div>@endsection
