@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Jindalridge offers Policy Skills Diagnostic, Quantitative Policy Coaching, Case Law Review Block, Global Hall Lab Studio, Graduate Policy Cohort, and Dean Progress Review across Sonipat, Rai, Kundli, Delhi NCR & Haryana Belt.</p>
        <div class="grid-3">
            @foreach([
                ['policy-skills-diagnostic','Policy Skills Diagnostic','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-policy-coaching','Quantitative Policy Coaching','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['case-law-review-block','Case Law Review Block','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['global-hall-lab-studio','Global Hall Lab Studio','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-policy-cohort','Graduate Policy Cohort','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
