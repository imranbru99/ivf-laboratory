@extends('layouts.app')

@section('title', 'Embryora IVF Laboratory')
@section('meta_description', 'San Diego embryology lots, culture clocks, and cryo audits — so every partner clinic has an honest lab status before transfer day.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Embryora<br>IVF Laboratory</h1>
        <p>San Diego embryology lots, culture clocks, and cryo audits — so every partner clinic has an honest lab status before transfer day.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request lab partnership</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse lab services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Embryora provides oocyte retrieval embryology, ICSI, embryo culture, cryopreservation, thaw/transfer support, and lab quality audits for Southern California clinic partners.</p>
        <div class="grid-3">
            @foreach([
                ['retrieval-embryology','Retrieval Embryology','Oocyte handling with lot clocks.','https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1600&q=80'],
                ['embryo-culture','Embryo Culture','Day-board culture with grades.','https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=1600&q=80'],
                ['cryopreservation','Cryopreservation','Vitrification with tank inventory.','https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Southern California clinics choose Embryora</h2>
        <p class="lede">An IVF lab that treats media lots, culture notes, and cryo tanks as one board — not three binders that never sync.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot boards that stick</h3>
                <p>Media and dish lots live on the case job.</p>
            </div>
            <div class="panel">
                <h3>Cryo audits tracked</h3>
                <p>Tank checks share one file with inventory invoices.</p>
            </div>
            <div class="panel">
                <h3>ERP-run lab ops</h3>
                <p>Retrievals, ICSI, culture, and transfers stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Embryora ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>57</strong> Cases this week</div>
                    <div class="metric"><strong>$386k</strong> Pipeline</div>
                    <div class="metric"><strong>12</strong> Cryo audits</div>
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
