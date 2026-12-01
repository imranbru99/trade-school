@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tradeschoolridge offers Trade Aptitude Skills Diagnostic, Applied Trade Math Coaching, Safety Literacy Block, Public Square Skills Lab, Trade School Cohort, and Master Trainer Progress Review across Cleveland, Ohio City, Tremont, Lakewood & Greater Cleveland.</p>
        <div class="grid-3">
            @foreach([
                ['trade-aptitude-skills-diagnostic','Trade Aptitude Skills Diagnostic','https://images.unsplash.com/photo-1581092162382-0388ec1b45a6?auto=format&fit=crop&w=1600&q=80'],
                ['applied-trade-math-coaching','Applied Trade Math Coaching','https://images.unsplash.com/photo-1504324250686-9f568bb8b4d8?auto=format&fit=crop&w=1600&q=80'],
                ['safety-literacy-block','Safety Literacy Block','https://images.unsplash.com/photo-1565796606842-a82e7f825445?auto=format&fit=crop&w=1600&q=80'],
                ['public-square-skills-lab','Public Square Skills Lab','https://images.unsplash.com/photo-1503387762-592deb58ef03?auto=format&fit=crop&w=1600&q=80'],
                ['trade-school-cohort','Trade School Cohort','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['master-trainer-progress-review','Master Trainer Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
