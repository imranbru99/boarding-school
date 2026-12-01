@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hallstead offers Campus & Dorm Tour, Boarding Enrollment, Residential Life Block, Family Weekend Conference, Study Hall & Evening Program, and Summer Residential Bridge across Exeter, Portsmouth, Hampton, Dover & Seacoast NH.</p>
        <div class="grid-3">
            @foreach([
                ['campus-dorm-tour','Campus & Dorm Tour','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['boarding-enrollment','Boarding Enrollment','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['residential-life-block','Residential Life Block','https://images.unsplash.com/photo-1560081316-cd05fb763d9a?auto=format&fit=crop&w=1600&q=80'],
                ['family-weekend-conference','Family Weekend Conference','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['study-hall-evening-program','Study Hall & Evening Program','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
                ['summer-residential-bridge','Summer Residential Bridge','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
