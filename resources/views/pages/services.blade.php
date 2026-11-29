@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sparrowglen offers pediatric surgery, acute inpatient care, developmental & specialty clinics, imaging for kids, child-life support, and family resource coordination across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['pediatric-surgery','Pediatric Surgery','https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1600&q=80'],
                ['acute-inpatient-care','Acute Inpatient Care','https://images.unsplash.com/photo-1581595220892-b0739db3ea0d?auto=format&fit=crop&w=1600&q=80'],
                ['developmental-clinic','Developmental Clinic','https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80'],
                ['pediatric-imaging','Pediatric Imaging','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['child-life-support','Child-Life Support','https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1600&q=80'],
                ['family-resource-coord','Family Resource Coord','https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=1600&q=80'],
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
