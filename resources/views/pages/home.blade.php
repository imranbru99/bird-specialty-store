@extends('layouts.app')

@section('title', 'Feathercroft Aviary')
@section('meta_description', 'Companion birds, nutrition programs, and flight-safe setups for Portland keepers — adoption matching and boarding tracked from first consult to pickup.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Feathercroft<br>Aviary</h1>
        <p>Companion birds, nutrition programs, and flight-safe setups for Portland keepers — adoption matching and boarding tracked from first consult to pickup.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a bird consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View aviary services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Feathercroft provides bird adoption matching, nutrition coaching, flight-cage builds, wing & nail grooming, short-term boarding, and enrichment workshops across greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['adoption-match','Adoption Match','Honest species matching before you bring a bird home.','https://images.unsplash.com/photo-1552728089-57bdde30beb3?auto=format&fit=crop&w=1600&q=80'],
                ['nutrition-coaching','Nutrition Coaching','Pellet transitions with logged follow-ups.','https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1600&q=80'],
                ['bird-boarding','Bird Boarding','Diet sheets and enrichment on every shift.','https://images.unsplash.com/photo-1522926193344-a0083e07f395?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland bird keepers choose Feathercroft</h2>
        <p class="lede">Staff who treat diet, enrichment, and quiet training as seriously as the cage sale — so birds thrive past the first month.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Species-honest matching</h3>
                <p>We decline mismatched homes instead of forcing a sale.</p>
            </div>
            <div class="panel">
                <h3>Nutrition programs</h3>
                <p>Pellet transitions and fresh-food plans logged for follow-up.</p>
            </div>
            <div class="panel">
                <h3>ERP-run boarding</h3>
                <p>Diet notes and med schedules stay on the boarding record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Feathercroft ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Birds in care</div>
                    <div class="metric"><strong>$61k</strong> Pipeline</div>
                    <div class="metric"><strong>16</strong> Boarders</div>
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
