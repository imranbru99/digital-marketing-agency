@extends('layouts.app')

@section('title', 'Clickridge Digital')
@section('meta_description', 'Austin digital marketing with paid media, SEO systems, and conversion analytics — every experiment and spend note stays on the job, not in a forgotten spreadsheet.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clickridge<br>Digital</h1>
        <p>Austin digital marketing with paid media, SEO systems, and conversion analytics — every experiment and spend note stays on the job, not in a forgotten spreadsheet.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a performance audit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View digital services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clickridge handles paid search, paid social, SEO programs, landing conversion work, analytics audits, and growth retainers across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['paid-search','Paid Search','Query-mined campaigns tied to landing pages.','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['seo-program','SEO Program','Organic work aimed at pages that convert.','https://images.unsplash.com/photo-1432888498266-38ffec0b36e5?auto=format&fit=crop&w=1600&q=80'],
                ['analytics-audit','Analytics Audit','Fix tracking before scaling spend.','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin growth teams pick Clickridge</h2>
        <p class="lede">Operators who treat tracking, creative tests, and budget pacing as one loop — not vanity metrics theater.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Tracking before spend</h3>
                <p>We validate events and attribution paths before scaling paid.</p>
            </div>
            <div class="panel">
                <h3>Experiment cadence</h3>
                <p>Tests have owners, hypotheses, and stop rules on the project record.</p>
            </div>
            <div class="panel">
                <h3>ERP-run media</h3>
                <p>Budgets, creatives, and invoices share one timeline for clients and buyers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clickridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Active accounts</div>
                    <div class="metric"><strong>$214k</strong> Media pipeline</div>
                    <div class="metric"><strong>65</strong> Creative SKUs</div>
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
