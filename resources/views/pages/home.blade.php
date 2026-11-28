@extends('layouts.app')

@section('title', 'Hearthline Remodel')
@section('meta_description', 'Kitchen, bath, and whole-home remodels for Seattle owners who want selection calendars, dust plans, and ERP-tracked invoices — not endless change chaos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Hearthline<br>Remodel</h1>
        <p>Kitchen, bath, and whole-home remodels for Seattle owners who want selection calendars, dust plans, and ERP-tracked invoices — not endless change chaos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a remodel consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View remodel services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hearthline delivers kitchen remodels, bath renovations, whole-home updates, basement finishes, design-build consults, and punch packages across Seattle and the Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['kitchen-remodel','Kitchen Remodel','Cabinets to stone with dust plans.','https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1600&q=80'],
                ['bath-remodel','Bath Remodel','Waterproofing-first tile baths.','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
                ['whole-home-remodel','Whole-Home Remodel','Phased multi-room renovations.','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Seattle remodels with Hearthline</h2>
        <p class="lede">Remodelers who lock selections early, protect living spaces, and keep allowances visible through every phase.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Selection deadlines</h3>
                <p>Cabinets, tile, and fixtures lock before demo so lead times do not stall framing.</p>
            </div>
            <div class="panel">
                <h3>Occupied-home care</h3>
                <p>Dust barriers, daily resets, and clear temporary kitchens.</p>
            </div>
            <div class="panel">
                <h3>ERP-run phases</h3>
                <p>Demo, rough-in, finishes, and invoices share one job timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Hearthline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Active remodels</div>
                    <div class="metric"><strong>$890k</strong> Pipeline</div>
                    <div class="metric"><strong>62</strong> Selections</div>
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
