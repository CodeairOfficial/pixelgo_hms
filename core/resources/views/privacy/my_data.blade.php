@extends('templates.basic.layouts.landing_master')

@section('content')
<main style="padding: 120px 24px 80px; max-width: 1100px; margin: 0 auto; color: #ffffff; font-family: var(--sans, sans-serif);">
    <div style="text-align: center; margin-bottom: 3rem;">
        <span style="display: inline-block; background: rgba(76,111,255,0.15); color: #4C6FFF; padding: 6px 16px; border-radius: 99px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 12px;">🇮🇳 India DPDP Act 2023 Compliance</span>
        <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 10px;">My Data &amp; Privacy Transparency Portal</h1>
        <p style="color: #9CA3AF; max-width: 650px; margin: 0 auto; font-size: 0.95rem;">Government of India rules mandate full transparency on what data is collected, why it is processed, and how you can exercise your Data Principal Rights.</p>
    </div>

    <!-- Data Transparency Cards Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; margin-bottom: 40px;">
        
        <!-- Card 1: Identity & Profile Data Captured -->
        <div style="background: #080c19; border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 24px;">
            <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; color: #4C6FFF;">
                <span>👤</span> Identity &amp; Contact Data
            </h3>
            <ul style="list-style: none; padding: 0; margin: 0; font-size: 0.88rem; color: #D1D5DB; display: flex; flex-direction: column; gap: 10px;">
                <li><strong>Name:</strong> {{ $capturedData['identity']['name'] }}</li>
                <li><strong>Email:</strong> {{ $capturedData['identity']['email'] }}</li>
                <li><strong>Mobile:</strong> {{ $capturedData['identity']['mobile'] }}</li>
                <li><strong>Data Status:</strong> Encrypted &amp; Stored in India Server</li>
            </ul>
        </div>

        <!-- Card 2: Security & Device Context -->
        <div style="background: #080c19; border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 24px;">
            <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; color: #10B981;">
                <span>🛡️</span> Security &amp; Device Context
            </h3>
            <ul style="list-style: none; padding: 0; margin: 0; font-size: 0.88rem; color: #D1D5DB; display: flex; flex-direction: column; gap: 10px;">
                <li><strong>Current IP:</strong> {{ $capturedData['device_security']['ip_address'] }}</li>
                <li><strong>Device User-Agent:</strong> {{ $capturedData['device_security']['user_agent'] }}</li>
                <li><strong>Jurisdiction:</strong> {{ $capturedData['device_security']['location_context'] }}</li>
                <li><strong>Third-Party Sharing:</strong> <span style="color: #10B981; font-weight: 700;">Zero Data Selling</span></li>
            </ul>
        </div>

        <!-- Card 3: Specified Processing Purposes -->
        <div style="background: #080c19; border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 24px;">
            <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; color: #F59E0B;">
                <span>🎯</span> Specified Purposes (DPDP Act)
            </h3>
            <ul style="list-style: none; padding: 0; margin: 0; font-size: 0.85rem; color: #D1D5DB; display: flex; flex-direction: column; gap: 8px;">
                @foreach($capturedData['purposes'] as $purpose)
                    <li style="display: flex; align-items: center; gap: 8px;">
                        <span style="color: #10B981;">✓</span> {{ $purpose }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Rights Portal & Actions -->
    <div style="background: #080c19; border: 1px solid rgba(76,111,255,0.25); border-radius: 24px; padding: 32px;">
        <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 8px;">Exercise Your DPDP Data Principal Rights</h2>
        <p style="color: #9CA3AF; font-size: 0.9rem; margin-bottom: 24px;">You have the right to access your complete data trail, request erasure, or contact our Data Protection Officer (DPO).</p>

        <div style="display: flex; gap: 16px; flex-wrap: wrap;">
            <!-- Export JSON -->
            <a href="{{ route('dpdp.export') }}" class="btn-pill variant-solid" style="padding: 12px 24px; font-size: 0.88rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; background: #4C6FFF; color: #fff; border-radius: 99px; font-weight: 700;">
                <span>📥</span> Export My Data (JSON)
            </a>

            <!-- Right to Erasure -->
            <button type="button" onclick="openErasureModal()" style="padding: 12px 24px; font-size: 0.88rem; background: rgba(239, 68, 68, 0.15); color: #EF4444; border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 99px; font-weight: 700; cursor: pointer;">
                <span>🗑️</span> Request Data Erasure (Right to be Forgotten)
            </button>

            <!-- DPO Email -->
            <a href="mailto:dpo@pixelgo.live" style="padding: 12px 24px; font-size: 0.88rem; background: rgba(255,255,255,0.08); color: #fff; border: 1px solid rgba(255,255,255,0.15); border-radius: 99px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                <span>✉️</span> Contact DPO (dpo@pixelgo.live)
            </a>
        </div>
    </div>
</main>

<script>
    function openErasureModal() {
        var email = prompt("Enter your email address to confirm DPDP Right to Erasure request:");
        if (!email) return;

        fetch("{{ route('dpdp.erasure.request') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ email: email, reason: "User requested DPDP Act 2023 Data Erasure" })
        }).then(res => res.json())
        .then(data => {
            alert(data.message);
        });
    }
</script>
@endsection
