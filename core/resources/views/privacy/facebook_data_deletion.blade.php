@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">FACEBOOK APP COMPLIANCE</div>
    <h1 class="subpage-title">Facebook Data <span>Deletion Instructions</span></h1>
    <p class="subpage-subtitle">If you signed in to {{ gs('site_name') }} with Facebook, this page explains how to ask Facebook to delete your data from our app, and what we delete when that happens.</p>
</section>

<!-- 2) INSTRUCTIONS -->
<section class="subpage-card-section">
    <div class="subpage-grid">
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-brands fa-facebook"></i></div>
                <h3 class="subpage-card-title">1. Remove the app on Facebook</h3>
                <p style="font-size: 0.95rem; color: #475569;">In Facebook, go to Settings &amp; Privacy &rarr; Settings &rarr; Apps and Websites, find {{ gs('site_name') }}, and choose Remove. Facebook then notifies us automatically that you asked for your data to be deleted.</p>
            </div>
        </div>

        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-trash-can"></i></div>
                <h3 class="subpage-card-title">2. What we delete</h3>
                <p style="font-size: 0.95rem; color: #475569;">We delete the data Facebook shared with us: your Facebook user ID, name, email address and profile photo, plus your {{ gs('site_name') }} account created through Facebook Login. The deletion is completed within 30 days of Facebook notifying us.</p>
            </div>
        </div>

        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-receipt"></i></div>
                <h3 class="subpage-card-title">3. What we keep</h3>
                <p style="font-size: 0.95rem; color: #475569;">Completed booking and payment records are kept only as anonymised records for as long as tax and accounting law requires. They are no longer linked to you or to your Facebook account.</p>
            </div>
        </div>

        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-envelope"></i></div>
                <h3 class="subpage-card-title">4. Ask us directly instead</h3>
                <p style="font-size: 0.95rem; color: #475569;">You can also request deletion without going through Facebook: use the erasure request on our <a href="{{ route('dpdp.mydata') }}">My Data &amp; Privacy</a> page, or write to us from the <a href="{{ route('contact') }}">contact page</a>. We will confirm by email and give you a confirmation code for your request.</p>
            </div>
        </div>
    </div>

    <p style="text-align: center; font-size: 0.9rem; color: #64748b; margin-top: 2rem;">Technical note for Meta review: Facebook POSTs a signed_request to our data-deletion callback URL (<code>/facebook/data-deletion</code>). We verify its signature against the Facebook app secret, record an erasure request, and return a JSON confirmation code and status URL.</p>
</section>

@endsection
