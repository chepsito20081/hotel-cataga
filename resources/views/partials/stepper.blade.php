@php $pasos = ['Fechas', 'Habitación', 'Pago', 'Confirmación']; @endphp
<div class="stepper mb-4">
    @foreach($pasos as $i => $p)
        <div class="step {{ $i + 1 < $paso ? 'done' : ($i + 1 == $paso ? 'active' : '') }}">
            <span class="dot">@if($i + 1 < $paso)<i class="bi bi-check-lg"></i>@else{{ $i + 1 }}@endif</span>
            <span>{{ $p }}</span>
        </div>
    @endforeach
</div>
