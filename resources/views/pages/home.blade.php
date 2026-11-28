@extends('layouts.app')

@section('title', 'Inflateward Attendants')
@section('meta_description', 'On-site bounce attendants with capacity logs and heat breaks — Phoenix hosts get watchful coverage, not an empty blower left alone in the yard.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Inflateward<br>Attendants</h1>
        <p>On-site bounce attendants with capacity logs and heat breaks — Phoenix hosts get watchful coverage, not an empty blower left alone in the yard.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book attendant coverage</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View safety packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Inflateward provides birthday attendant shifts, school carnival coverage, dual-unit monitoring, weather watch add-ons, and overnight event standby across the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['birthday-shift','Birthday Shifts','Capacity logs for backyard units.','https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1600&q=80'],
                ['school-carnival','School Carnivals','Radio-backed multi-hour coverage.','https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80'],
                ['dual-unit','Dual-Unit Monitor','Two mats, one coordinated watch.','https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why East Valley hosts choose Inflateward</h2>
        <p class="lede">Inflatables fail when nobody watches capacity, shoes, and weather. We staff the mat with a written log.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Capacity logs</h3>
                <p>Entry counts and age bands stay on a clipboard tied to the job.</p>
            </div>
            <div class="panel">
                <h3>Heat protocols</h3>
                <p>Shade rotations and water breaks are scheduled for Arizona afternoons.</p>
            </div>
            <div class="panel">
                <h3>ERP-run coverage</h3>
                <p>Attendants, radios, and invoices live in one admin.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Inflateward ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>44</strong> Weekend shifts</div>
                    <div class="metric"><strong>$72k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Active kits</div>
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
