@extends('layouts.storefront')
@section('title','Contacto')
@section('content')
<section class="section shell contact-section">
    <div class="contact-layout">
        <article class="contact-intro">
            <span class="eyebrow">CONTACTO COMERCIAL</span>
            <h1>¿En qué podemos ayudarte?</h1>
            <p class="contact-lead">Cuéntanos qué necesitas. Podemos ayudarte con disponibilidad, compras empresariales, componentes, electrónica y coordinación de entregas.</p>
            <div class="contact-company">
                <strong>{{ $company['company.name']??'VG Import' }}</strong>
                <span>{{ $company['company.email']??'' }}</span>
                @if($company['company.phone']??null)<span>{{ $company['company.phone'] }}</span>@endif
                <span>{{ $company['company.address']??'' }}</span>
            </div>
        </article>
        <form class="contact-form" method="post" action="{{ route('pages.contact.store') }}">
            @csrf
            <div class="form-grid contact-form-grid">
                <label>Nombre completo<input name="name" value="{{ old('name',auth()->user()?->name) }}" autocomplete="name" required></label>
                <label>Correo electrónico<input type="email" name="email" value="{{ old('email',auth()->user()?->email) }}" autocomplete="email" required></label>
                <label>Teléfono<input name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="Opcional"></label>
                <label>Asunto<input name="subject" value="{{ old('subject') }}" placeholder="Ej.: cotización para empresa" required></label>
                <label class="full">Mensaje<textarea name="message" rows="7" placeholder="Describe los productos, cantidades o la consulta que quieres realizar" required>{{ old('message') }}</textarea></label>
            </div>
            <button class="btn contact-submit">Enviar consulta</button>
            <small class="contact-privacy">Usaremos estos datos únicamente para responder y gestionar tu consulta.</small>
        </form>
    </div>
</section>
@endsection
