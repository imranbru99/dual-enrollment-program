@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Dualenrollcrest offers College Readiness Skills Diagnostic, Dual-Credit Math Coaching, College Composition Block, Congress Ave Study Lab, Dual Enrollment Cohort, and Advisor Progress Review across Austin, Round Rock, Cedar Park, Pflugerville & Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['college-readiness-skills-diagnostic','College Readiness Skills Diagnostic','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['dual-credit-math-coaching','Dual-Credit Math Coaching','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['college-composition-block','College Composition Block','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['congress-ave-study-lab','Congress Ave Study Lab','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['dual-enrollment-cohort','Dual Enrollment Cohort','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['advisor-progress-review','Advisor Progress Review','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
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
