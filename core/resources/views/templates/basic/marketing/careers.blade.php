@extends($activeTemplate . 'layouts.marketing')
@section('content')

<section class="pg-hero">
    <h1>Build The Autonomous Operating System <span class="accent">For Global Hospitality</span></h1>
    <p class="lede">We are a team of distributed builders, designers, and hospitality obsessives solving complex real-time distributed systems problems. If you thrive on autonomy, high engineering standards, and tangible industry impact, you belong here.</p>
    <div class="cta-row">
        <a class="btn" href="#open-roles">Explore Open Roles</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Meet Our Founders</a>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Why Builders Choose PixelGo</h2>
        <p>We treat engineering as a craft and reward high-impact execution with true ownership and uninhibited growth.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">H</div>
                <h3>High-Agency Culture</h3>
                <p>No bureaucracy, unnecessary meetings, or micro-management. You own your feature architecture from initial schema design right through to production deployment.</p>
            </div>
            <div class="m-card">
                <div class="mk">R</div>
                <h3>Remote-First Flexibility</h3>
                <p>Work from anywhere in the world. We collaborate asynchronously across timezones, measured entirely on output, code clarity, and system stability.</p>
            </div>
            <div class="m-card">
                <div class="mk">E</div>
                <h3>Direct Revenue Share and Equity</h3>
                <p>We believe core contributors should participate directly in the company's financial upside through competitive compensation and long-term equity upside.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Substance Over Hype, Precision Over Hacks</h2>
        <p>Hospitality operating systems cannot afford downtime on a Friday night during peak dinner service. That means our engineering philosophy prioritizes rock-solid data integrity, zero-latency local caching, and clean, legible codebases over fleeting industry buzzwords. We write clean, self-documenting code with rigorous test coverage. We optimize queries and frontend payloads to load instantly on any hardware. We listen directly to restaurant managers and hotel clerks to guide UX decisions.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">B</div>
                <h3>Backend Core</h3>
                <p>Laravel, PHP 8.3, MySQL, Redis, WebSockets, REST APIs.</p>
            </div>
            <div class="m-card">
                <div class="mk">F</div>
                <h3>Frontend and UI</h3>
                <p>Vue/Blade, GSAP, Modern CSS Grid, Offline Service Workers.</p>
            </div>
            <div class="m-card">
                <div class="mk">M</div>
                <h3>Mobile App</h3>
                <p>Flutter / Native Android and iOS Pocket POS Terminals.</p>
            </div>
            <div class="m-card">
                <div class="mk">D</div>
                <h3>DevOps and Cloud</h3>
                <p>AWS, Docker, CI/CD Pipelines, Automated Failover Clusters.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Transparent 4-Step Onboarding</h2>
        <p>We respect your time. Our interview process is fast, realistic, and focused entirely on practical technical capability.</p>
        </div>
        <ol class="m-steps">
<li><div><strong>Application and Code Review</strong><p style="color:var(--muted);margin:4px 0 0">Send us your GitHub, portfolio, or past projects. We evaluate real code and architecture decisions over formatted CVs.</p></div></li>
<li><div><strong>Technical Deep-Dive</strong><p style="color:var(--muted);margin:4px 0 0">A 45-minute conversation with our Lead Architect discussing system scaling, database locking, and real-time synchronization.</p></div></li>
<li><div><strong>Practical Challenge</strong><p style="color:var(--muted);margin:4px 0 0">A concise, paid take-home challenge or pair-programming exercise focused on a real hospitality POS concurrency problem.</p></div></li>
<li><div><strong>Offer and Onboarding</strong><p style="color:var(--muted);margin:4px 0 0">We make fast decisions within 48 hours of completing your challenge, aligning on compensation, equity, and immediate start dates.</p></div></li>
        </ol>
    </div>
</section>
<section class="sec" id="open-roles">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Open Positions at PixelGo</h2>
            <p>Help us engineer the next generation of hospitality enterprise infrastructure.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <h3>Senior Backend Engineer (Laravel / Real-Time Systems)</h3>
                <p><span class="m-tag">Remote / Global</span> <span class="m-tag">Full-Time</span> <span class="m-tag">High Equity and Competitive Salary</span></p>
                <p style="margin-top:16px"><a class="btn btn-sm" href="{{ route('contact') }}">Apply Now</a></p>
            </div>
            <div class="m-card">
                <h3>Frontend and UI/UX Systems Engineer (Modern CSS / GSAP)</h3>
                <p><span class="m-tag">Remote / Global</span> <span class="m-tag">Full-Time</span> <span class="m-tag">High Equity and Competitive Salary</span></p>
                <p style="margin-top:16px"><a class="btn btn-sm" href="{{ route('contact') }}">Apply Now</a></p>
            </div>
            <div class="m-card">
                <h3>Mobile Architect (Flutter / Android POS Terminal Hardware)</h3>
                <p><span class="m-tag">Remote / Global</span> <span class="m-tag">Full-Time</span> <span class="m-tag">High Equity and Competitive Salary</span></p>
                <p style="margin-top:16px"><a class="btn btn-sm" href="{{ route('contact') }}">Apply Now</a></p>
            </div>
            <div class="m-card">
                <h3>Enterprise Hospitality Solution Architect and Onboarding Lead</h3>
                <p><span class="m-tag">APAC / MENA / Hybrid</span> <span class="m-tag">Full-Time</span> <span class="m-tag">Revenue Share and Commission</span></p>
                <p style="margin-top:16px"><a class="btn btn-sm" href="{{ route('contact') }}">Apply Now</a></p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>We Always Make Room For Exceptional Talent</h2>
            <p>If you are a prolific builder or hospitality innovator who feels strongly aligned with our engineering standards, send us a direct message outlining what you can build.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
        <a class="btn" href="{{ route('contact') }}">Submit General Application</a>
        </div>
    </div>
</section>

@endsection
