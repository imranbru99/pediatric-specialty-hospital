@extends('layouts.app')

@section('title', 'Sparrowglen Children\'s Hospital')
@section('meta_description', 'Seattle pediatric specialty hospital for kids\' surgery, acute care, developmental clinics, and family stays — child-life notes and OR blocks share one board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sparrowglen<br>Children's Hospital</h1>
        <p>Seattle pediatric specialty hospital for kids\' surgery, acute care, developmental clinics, and family stays — child-life notes and OR blocks share one board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Find pediatric care</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View children\'s services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sparrowglen offers pediatric surgery, acute inpatient care, developmental & specialty clinics, imaging for kids, child-life support, and family resource coordination across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['pediatric-surgery','Pediatric Surgery','OR pathways with child-life prep.','https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1600&q=80'],
                ['acute-inpatient-care','Acute Inpatient Care','Family-centered med-surg stays.','https://images.unsplash.com/photo-1581595220892-b0739db3ea0d?auto=format&fit=crop&w=1600&q=80'],
                ['developmental-clinic','Developmental Clinic','Specialty evals with shared packets.','https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Puget Sound families choose Sparrowglen</h2>
        <p class="lede">A children\'s specialty hospital where child-life prep, pediatric dosing inventory, and family lodging notes live in one ERP — not sticky notes at the nurses station.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Child-life on the case</h3>
                <p>Prep notes travel with OR and clinic encounters.</p>
            </div>
            <div class="panel">
                <h3>Pediatric inventory</h3>
                <p>Weight-based dosing supplies and kid-sized DME stay stocked.</p>
            </div>
            <div class="panel">
                <h3>Family-centered stays</h3>
                <p>Sibling and lodging notes attach to the inpatient job.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sparrowglen ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>92</strong> Peds census</div>
                    <div class="metric"><strong>$640k</strong> OR pipeline</div>
                    <div class="metric"><strong>51</strong> Clinic today</div>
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
