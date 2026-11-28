@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearpulse offers Class I/II assembly, sterile packaging, OEM private-label builds, validation support, and spare-kit fulfillment across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['device-assembly','Device Assembly','https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80'],
                ['sterile-packaging','Sterile Packaging','https://images.unsplash.com/photo-1581093458791-9d42e3c7e7c4?auto=format&fit=crop&w=1600&q=80'],
                ['oem-private-label','OEM Private Label','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['validation-support','Validation Support','https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=1600&q=80'],
                ['spare-kit-fulfill','Spare Kit Fulfill','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['prototype-run','Prototype Run','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80'],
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
