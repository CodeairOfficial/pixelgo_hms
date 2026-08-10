@php
    $dashboardContent = getContent('dashboard.content', true);
@endphp

<section class="section-premium" id="dashboard">
    <div class="container">
        <div class="dashboard-showcase reveal">
            <img src="{{ getImage('assets/images/frontend/dashboard/' . @$dashboardContent->data_values->image, '1340x860') }}" alt="@lang('Dashboard Preview')">
            <div class="dashboard-glow"></div>
        </div>
    </div>
</section>