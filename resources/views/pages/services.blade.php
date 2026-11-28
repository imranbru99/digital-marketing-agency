@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clickridge handles paid search, paid social, SEO programs, landing conversion work, analytics audits, and growth retainers across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['paid-search','Paid Search','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['paid-social','Paid Social','https://images.unsplash.com/photo-1432888498266-38ffec0b36e5?auto=format&fit=crop&w=1600&q=80'],
                ['seo-program','SEO Program','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['landing-conversion','Landing Conversion','https://images.unsplash.com/photo-1533750516457-a7f992034fec?auto=format&fit=crop&w=1600&q=80'],
                ['analytics-audit','Analytics Audit','https://images.unsplash.com/photo-1504868584819-f8e8b4b67b8f?auto=format&fit=crop&w=1600&q=80'],
                ['growth-retainer','Growth Retainer','https://images.unsplash.com/photo-1611926653458-09294b3142bf?auto=format&fit=crop&w=1600&q=80'],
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
