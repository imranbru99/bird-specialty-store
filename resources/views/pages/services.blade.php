@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Feathercroft provides bird adoption matching, nutrition coaching, flight-cage builds, wing & nail grooming, short-term boarding, and enrichment workshops across greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['adoption-match','Adoption Match','https://images.unsplash.com/photo-1552728089-57bdde30beb3?auto=format&fit=crop&w=1600&q=80'],
                ['nutrition-coaching','Nutrition Coaching','https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1600&q=80'],
                ['flight-setup','Flight Setup','https://images.unsplash.com/photo-1522926193344-a0083e07f395?auto=format&fit=crop&w=1600&q=80'],
                ['grooming-visit','Wing & Nail Grooming','https://images.unsplash.com/photo-1452570053594-1b985d6ea890?auto=format&fit=crop&w=1600&q=80'],
                ['bird-boarding','Bird Boarding','https://images.unsplash.com/photo-1544928147-79a2dbc1f389?auto=format&fit=crop&w=1600&q=80'],
                ['enrichment-workshop','Enrichment Workshop','https://images.unsplash.com/photo-1480044965905-02098d419e00?auto=format&fit=crop&w=1600&q=80'],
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
