@extends('layouts.app')

@section('title', 'Pixelhaul Arcade Rentals')
@section('meta_description', 'Cabinet deliveries with power maps and free-play configs — Chicago hosts rent arcade floors that stage clean, not a pile of mystery cords.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pixelhaul<br>Arcade Rentals</h1>
        <p>Cabinet deliveries with power maps and free-play configs — Chicago hosts rent arcade floors that stage clean, not a pile of mystery cords.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Rent arcade machines</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse cabinet catalog</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pixelhaul rents classic cabinets, multi-game machines, racing sims, pinball units, corporate activation floors, and tech-on-site packages across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['classic-cabinet','Classic Cabinets','Free-play uprights with serial tracking.','https://images.unsplash.com/photo-1511882150382-421056c89033?auto=format&fit=crop&w=1600&q=80'],
                ['racing-sim','Racing Sims','Sit-down sims for activations.','https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1600&q=80'],
                ['activation-floor','Activation Floors','Mapped multi-cabinet layouts.','https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Chicagoland hosts choose Pixelhaul</h2>
        <p class="lede">Arcade floors fail when delivery crews lack dock notes and power plans. We stage cabinets like production gear.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Dock-aware delivery</h3>
                <p>Freight elevators, ramps, and load windows print on the job.</p>
            </div>
            <div class="panel">
                <h3>Cabinet serial tracking</h3>
                <p>Every machine leaves with a serial and free-play config note.</p>
            </div>
            <div class="panel">
                <h3>ERP-run warehouse</h3>
                <p>Fleet, tech kits, and invoices stay visible for weekend peaks.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pixelhaul ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Cabinets ready</div>
                    <div class="metric"><strong>$118k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Weekend crews</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
