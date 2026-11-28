@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pixelhaul rents classic cabinets, multi-game machines, racing sims, pinball units, corporate activation floors, and tech-on-site packages across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['classic-cabinet','Classic Cabinet Rental','https://images.unsplash.com/photo-1511882150382-421056c89033?auto=format&fit=crop&w=1600&q=80'],
                ['multi-game','Multi-Game Machine','https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1600&q=80'],
                ['racing-sim','Racing Sim Rental','https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?auto=format&fit=crop&w=1600&q=80'],
                ['pinball-unit','Pinball Unit','https://images.unsplash.com/photo-1551103782-8ab07afd45c1?auto=format&fit=crop&w=1600&q=80'],
                ['activation-floor','Brand Activation Floor','https://images.unsplash.com/photo-1593305841991-05c297ba4575?auto=format&fit=crop&w=1600&q=80'],
                ['tech-onsite','Tech On-Site Package','https://images.unsplash.com/photo-1552820728-8b83bb6b773f?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
