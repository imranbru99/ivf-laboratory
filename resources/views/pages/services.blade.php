@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Embryora provides oocyte retrieval embryology, ICSI, embryo culture, cryopreservation, thaw/transfer support, and lab quality audits for Southern California clinic partners.</p>
        <div class="grid-3">
            @foreach([
                ['retrieval-embryology','Retrieval Embryology','https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1600&q=80'],
                ['icsi','ICSI','https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=1600&q=80'],
                ['embryo-culture','Embryo Culture','https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80'],
                ['cryopreservation','Cryopreservation','https://images.unsplash.com/photo-1487412720507-55c9ab81afcc?auto=format&fit=crop&w=1600&q=80'],
                ['thaw-transfer-support','Thaw / Transfer Support','https://images.unsplash.com/photo-1505576391880-b3f9d713dc28?auto=format&fit=crop&w=1600&q=80'],
                ['lab-quality-audit','Lab Quality Audit','https://images.unsplash.com/photo-1584820927498-cfe50432d73d?auto=format&fit=crop&w=1600&q=80'],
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
