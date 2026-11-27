@extends('layouts.app')
@section('titulo', 'Buscar habitación')
@section('sin_errores', '1')

@section('hero')
<section class="hero" style="background-image:linear-gradient(105deg,rgba(8,51,60,.93) 20%,rgba(10,31,38,.45)),url('{{ asset('img/habitaciones/suite-pres-a.jpg') }}')">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 text-white">
                <span class="eyebrow">Sauna · Restaurante · Gym · Hotel</span>
                <h1 class="display-4 mb-3">Reserva tu estancia en Catága Club</h1>
                <p class="lead mb-0" style="color:#d7e2e5">Elige tus fechas, paga con QR en minutos y recibe tu confirmación.</p>
            </div>
            <div class="col-lg-5 ms-lg-auto">
                <div class="card search-card">
                    <div class="card-body p-4">
                        <h4 class="mb-3">Selecciona tus fechas</h4>
                        @if($errors->any())
                            <div class="alert alert-danger py-2 small">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
                        @endif
                        <form method="POST" action="{{ route('cliente.buscar.post') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Check-in</label>
                                    <input type="date" id="in" name="fechaCheckIn" min="{{ now()->toDateString() }}" value="{{ old('fechaCheckIn') }}" class="form-control" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small">Check-out</label>
                                    <input type="date" id="out" name="fechaCheckOut" min="{{ now()->addDay()->toDateString() }}" value="{{ old('fechaCheckOut') }}" class="form-control" required>
                                </div>
                            </div>
                            <div class="text-center text-petroleo fw-semibold my-3" style="min-height:24px;color:var(--petroleo)"><i class="bi bi-moon-stars me-1"></i><span id="noches">Elige tus fechas</span></div>
                            <button class="btn btn-gold w-100 py-2 fs-6"><i class="bi bi-search me-1"></i>Buscar habitaciones</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('contenido')
@include('partials.stepper', ['paso' => 1])

<h3 class="mb-1">Nuestras habitaciones</h3>
<p class="text-suave mb-4">Elige tus fechas arriba para ver cuáles están disponibles.</p>
<div class="row g-3 mb-5">
    @foreach($habitaciones as $h)
        <div class="col-6 col-lg-3">
            <a href="#" class="mini-room text-decoration-none" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">
                <img src="{{ $h->foto }}" alt="{{ $h->nombre }}" loading="lazy">
                <div class="cap">
                    <div class="serif fs-5 lh-sm">{{ $h->nombre }}</div>
                    <small style="color:var(--dorado)">Desde S/ {{ number_format($h->precioNoche, 0) }} por noche</small>
                </div>
            </a>
        </div>
    @endforeach
</div>

<h3 class="mb-1">Galería</h3>
<p class="text-suave mb-3">Mira nuestras habitaciones por dentro.</p>
@php
    $galeria = $habitaciones->flatMap(fn ($h) => collect($h->fotos)->map(fn ($f) => ['src' => $f, 'nombre' => $h->nombre]));
@endphp
<div class="row g-2 mb-5">
    @foreach($galeria as $g)
        <div class="col-6 col-md-4 col-lg-3">
            <a href="#" class="mini-room galeria-item text-decoration-none" style="height:180px" data-src="{{ $g['src'] }}" data-nombre="{{ $g['nombre'] }}">
                <img src="{{ $g['src'] }}" alt="{{ $g['nombre'] }}" loading="lazy">
                <div class="cap"><small>{{ $g['nombre'] }}</small></div>
            </a>
        </div>
    @endforeach
</div>

<div class="modal fade" id="modalFoto" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-white border-0">
            <div class="modal-header border-0 pb-0"><h5 class="modal-title serif" id="fotoTitulo"></h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body text-center"><img id="fotoGrande" src="" alt="" class="img-fluid rounded" style="max-height:75vh"></div>
        </div>
    </div>
</div>

<h3 class="mb-3">Todo en un solo lugar</h3>
<div class="row g-3 mb-5">
    @foreach([['bi-building','Hotel','Habitaciones cómodas para tu descanso.'],['bi-thermometer-sun','Sauna','Relájate en nuestros ambientes.'],['bi-cup-hot','Restaurante','Disfruta sin salir del club.'],['bi-heart-pulse','Gym','Mantén tu rutina de ejercicio.']] as $s)
        <div class="col-6 col-lg-3"><div class="card service h-100"><div><span class="ico"><i class="bi {{ $s[0] }}"></i></span></div><h5>{{ $s[1] }}</h5><p class="text-suave small mb-0">{{ $s[2] }}</p></div></div>
    @endforeach
</div>

<h3 class="mb-3">¿Cómo funciona?</h3>
<div class="row g-3">
    @foreach([['1','Elige tus fechas y habitación','Mira las habitaciones libres y su precio total.'],['2','Paga con el QR','Tienes 15 minutos para pagar con tu celular.'],['3','Recibe tu confirmación','Recepción valida tu pago y descargas tu comprobante.']] as $p)
        <div class="col-md-4"><div class="card h-100"><div class="card-body d-flex gap-3"><span class="paso-num">{{ $p[0] }}</span><div><div class="fw-semibold">{{ $p[1] }}</div><div class="text-suave small">{{ $p[2] }}</div></div></div></div></div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
const i = document.getElementById('in'), o = document.getElementById('out'), n = document.getElementById('noches');
const p = x => String(x).padStart(2, '0');
function calcular() {
    if (i.value) {
        const d = new Date(i.value + 'T00:00:00'); d.setDate(d.getDate() + 1);
        o.min = d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate());
        if (o.value && o.value <= i.value) o.value = '';
    }
    if (i.value && o.value) {
        const dias = Math.round((new Date(o.value + 'T00:00:00') - new Date(i.value + 'T00:00:00')) / 864e5);
        n.textContent = dias + (dias === 1 ? ' noche' : ' noches');
    } else { n.textContent = 'Elige tus fechas'; }
}
i.addEventListener('change', calcular); o.addEventListener('change', calcular); calcular();
document.querySelectorAll('.galeria-item').forEach(a => a.addEventListener('click', ev => {
    ev.preventDefault();
    document.getElementById('fotoGrande').src = a.dataset.src;
    document.getElementById('fotoTitulo').textContent = a.dataset.nombre;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalFoto')).show();
}));
</script>
@endpush
