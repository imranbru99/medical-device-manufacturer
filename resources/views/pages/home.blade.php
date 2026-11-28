@extends('layouts.app')

@section('title', 'Clearpulse MedWorks')
@section('meta_description', 'Twin Cities medical device builds with lot-traced components, cleanroom slots, and ERP-backed DHR packets — so clinics receive documented kits, not loose parts.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearpulse<br>MedWorks</h1>
        <p>Twin Cities medical device builds with lot-traced components, cleanroom slots, and ERP-backed DHR packets — so clinics receive documented kits, not loose parts.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a build quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View manufacturing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearpulse offers Class I/II assembly, sterile packaging, OEM private-label builds, validation support, and spare-kit fulfillment across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['device-assembly','Device Assembly','BOM-locked builds with lot maps.','https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80'],
                ['sterile-packaging','Sterile Packaging','Seal and sterilization lots logged.','https://images.unsplash.com/photo-1581093458791-9d42e3c7e7c4?auto=format&fit=crop&w=1600&q=80'],
                ['oem-private-label','OEM Private Label','Controlled art and IFU versions.','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities clinics choose Clearpulse</h2>
        <p class="lede">A device maker that treats BOM revisions, sterilization lots, and ship releases as one DHR trail — not scattered spreadsheets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot-traced builds</h3>
                <p>Every assembly maps component lots and inspection stamps before release.</p>
            </div>
            <div class="panel">
                <h3>Cleanroom slots</h3>
                <p>ISO gowning windows and environmental logs stay on the job.</p>
            </div>
            <div class="panel">
                <h3>ERP-backed DHRs</h3>
                <p>Work orders, inventory holds, and invoices share one device record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearpulse ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open WO</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>310</strong> Kit lots</div>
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
