@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ignouspan offers Program Readiness Skills Diagnostic, Degree Module Coaching, Assignment Review Block, Maidan Garhi Study Studio, Open University Cohort, and Program Mentor Progress Review across New Delhi, Maidan Garhi, Saket, Hauz Khas and South Delhi.</p>
        <div class="grid-3">
            @foreach([
                ['program-readiness-skills-diagnostic','Program Readiness Skills Diagnostic','https://images.unsplash.com/photo-1571260897557-8a63fbd2f3cd?auto=format&fit=crop&w=1600&q=80'],
                ['degree-module-coaching','Degree Module Coaching','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['assignment-review-block','Assignment Review Block','https://images.unsplash.com/photo-1434030432523-1c973eba2f80?auto=format&fit=crop&w=1600&q=80'],
                ['maidan-garhi-study-studio','Maidan Garhi Study Studio','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['open-university-cohort','Open University Cohort','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['program-mentor-progress-review','Program Mentor Progress Review','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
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
