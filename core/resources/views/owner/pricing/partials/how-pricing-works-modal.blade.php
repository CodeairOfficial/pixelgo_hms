<!-- How Pricing Works Modal -->
<div class="modal fade" id="howPricingWorksModal" tabindex="-1" aria-labelledby="howPricingWorksModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="howPricingWorksModalLabel">
                    <i class="las la-question-circle"></i> How Pricing Works
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Navigation Tabs -->
                <ul class="nav nav-tabs" id="pricingTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="seasonal-tab" data-bs-toggle="tab" data-bs-target="#seasonal" type="button" role="tab" aria-controls="seasonal" aria-selected="true">
                            <i class="las la-calendar-alt"></i> Seasonal Pricing
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="demand-tab" data-bs-toggle="tab" data-bs-target="#demand" type="button" role="tab" aria-controls="demand" aria-selected="false">
                            <i class="las la-chart-line"></i> Demand-Based Pricing
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="discounts-tab" data-bs-toggle="tab" data-bs-target="#discounts" type="button" role="tab" aria-controls="discounts" aria-selected="false">
                            <i class="las la-percentage"></i> Discounts & Corporate Rates
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content mt-4" id="pricingTabsContent">
                    <!-- Seasonal Pricing Tab -->
                    <div class="tab-pane fade show active" id="seasonal" role="tabpanel" aria-labelledby="seasonal-tab">
                        <div class="row">
                            <div class="col-lg-8">
                                <h5 class="text-primary mb-3">
                                    <i class="las la-calendar-alt"></i> Seasonal Pricing Rules
                                </h5>
                                <p class="text-muted mb-4">
                                    Seasonal pricing allows you to automatically adjust room rates based on different seasons, holidays, or special events throughout the year.
                                </p>

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <div class="feature-icon bg-primary">
                                                <i class="las la-sun"></i>
                                            </div>
                                            <h6>Peak Season Pricing</h6>
                                            <p class="small text-muted">Increase rates during high-demand periods like summer holidays, festivals, or local events.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <div class="feature-icon bg-info">
                                                <i class="las la-snowflake"></i>
                                            </div>
                                            <h6>Off-Season Discounts</h6>
                                            <p class="small text-muted">Reduce rates during low-demand periods to attract more bookings.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <div class="feature-icon bg-warning">
                                                <i class="las la-calendar-day"></i>
                                            </div>
                                            <h6>Date Range Rules</h6>
                                            <p class="small text-muted">Set specific pricing for exact date ranges with flexible start and end dates.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <div class="feature-icon bg-success">
                                                <i class="las la-percentage"></i>
                                            </div>
                                            <h6>Flexible Adjustments</h6>
                                            <p class="small text-muted">Apply percentage increases/decreases or fixed amount adjustments to base rates.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <h6>How It Works:</h6>
                                    <ol class="list-group list-group-numbered">
                                        <li class="list-group-item d-flex justify-content-between align-items-start">
                                            <div class="ms-2 me-auto">
                                                <div class="fw-bold">Define Season</div>
                                                Set the date range for your seasonal pricing rule
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-start">
                                            <div class="ms-2 me-auto">
                                                <div class="fw-bold">Set Adjustment</div>
                                                Choose percentage or fixed amount adjustment
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-start">
                                            <div class="ms-2 me-auto">
                                                <div class="fw-bold">Apply to Room Types</div>
                                                Select which room types the rule applies to
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-start">
                                            <div class="ms-2 me-auto">
                                                <div class="fw-bold">Automatic Application</div>
                                                The system automatically applies the rule during booking
                                            </div>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="example-card">
                                    <h6 class="text-success mb-3">
                                        <i class="las la-lightbulb"></i> Example
                                    </h6>
                                    <div class="bg-light p-3 rounded">
                                        <strong class="text-dark">Summer Peak Season</strong><br>
                                        <small class="text-dark">June 1 - August 31</small><br>
                                        <span class="badge bg-primary">+25% increase</span><br><br>
                                        
                                        <strong class="text-dark">Base Rate:</strong> <span class="text-dark">₹8,300/night</span><br>
                                        <strong class="text-dark">Summer Rate:</strong> <span class="text-dark">₹10,375/night</span><br><br>
                                        
                                        <small class="text-dark">
                                            This rule automatically increases all room rates by 25% during the summer months.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Demand-Based Pricing Tab -->
                    <div class="tab-pane fade" id="demand" role="tabpanel" aria-labelledby="demand-tab">
                        <div class="row">
                            <div class="col-lg-8">
                                <h5 class="text-success mb-3">
                                    <i class="las la-chart-line"></i> Demand-Based Pricing Rules
                                </h5>
                                <p class="text-muted mb-4">
                                    Demand-based pricing automatically adjusts room rates based on current occupancy levels, helping you maximize revenue during high-demand periods and attract bookings during low-demand times.
                                </p>

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <div class="feature-icon bg-success">
                                                <i class="las la-chart-bar"></i>
                                            </div>
                                            <h6>Occupancy-Based Rates</h6>
                                            <p class="small text-muted">Automatically adjust prices based on current hotel occupancy percentage.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <div class="feature-icon bg-warning">
                                                <i class="las la-tachometer-alt"></i>
                                            </div>
                                            <h6>Real-Time Adjustments</h6>
                                            <p class="small text-muted">Prices update automatically as occupancy levels change throughout the day.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <div class="feature-icon bg-info">
                                                <i class="las la-layer-group"></i>
                                            </div>
                                            <h6>Tiered Pricing</h6>
                                            <p class="small text-muted">Set multiple occupancy thresholds with different pricing adjustments.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <div class="feature-icon bg-danger">
                                                <i class="las la-fire"></i>
                                            </div>
                                            <h6>High Demand Premiums</h6>
                                            <p class="small text-muted">Increase rates when occupancy is high to maximize revenue.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <h6>Occupancy Thresholds:</h6>
                                    <div class="progress-stack">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-success">Low Occupancy (0-50%)</span>
                                            <span class="badge bg-success">-10% discount</span>
                                        </div>
                                        <div class="progress mb-3" style="height: 8px;">
                                            <div class="progress-bar bg-success" style="width: 50%"></div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-warning">Medium Occupancy (51-80%)</span>
                                            <span class="badge bg-warning">Base rate</span>
                                        </div>
                                        <div class="progress mb-3" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: 80%"></div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-danger">High Occupancy (81-100%)</span>
                                            <span class="badge bg-danger">+20% premium</span>
                                        </div>
                                        <div class="progress mb-3" style="height: 8px;">
                                            <div class="progress-bar bg-danger" style="width: 100%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="example-card">
                                    <h6 class="text-success mb-3">
                                        <i class="las la-lightbulb"></i> Example
                                    </h6>
                                    <div class="bg-light p-3 rounded">
                                        <strong class="text-dark">Current Occupancy: 85%</strong><br>
                                        <span class="badge bg-danger">High Demand</span><br><br>
                                        
                                        <strong class="text-dark">Base Rate:</strong> <span class="text-dark">₹8,300/night</span><br>
                                        <strong class="text-dark">Adjusted Rate:</strong> <span class="text-dark">₹9,960/night</span><br>
                                        <small class="text-success">+20% premium applied</small><br><br>
                                        
                                        <small class="text-dark">
                                            When occupancy is above 80%, the system automatically applies a 20% premium to maximize revenue.
                                        </small>
                                    </div>
                                    
                                    <div class="mt-3 p-3 bg-info bg-opacity-10 rounded">
                                        <h6 class="text-info mb-2">
                                            <i class="las la-info-circle"></i> Smart Tip
                                        </h6>
                                        <small class="text-dark">
                                            Combine demand-based pricing with seasonal rules for maximum revenue optimization!
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Discounts & Corporate Rates Tab -->
                    <div class="tab-pane fade" id="discounts" role="tabpanel" aria-labelledby="discounts-tab">
                        <div class="row">
                            <div class="col-lg-8">
                                <h5 class="text-warning mb-3">
                                    <i class="las la-percentage"></i> Discounts & Corporate Rates
                                </h5>
                                <p class="text-muted mb-4">
                                    Create flexible discount rules and special corporate rates to attract different customer segments and build long-term business relationships.
                                </p>

                                <!-- Discount Rules Section -->
                                <div class="mb-5">
                                    <h6 class="text-warning mb-3">
                                        <i class="las la-tags"></i> Discount Rules
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="feature-card small-card">
                                                <div class="feature-icon bg-warning small">
                                                    <i class="las la-clock"></i>
                                                </div>
                                                <h6 class="small">Early Bird</h6>
                                                <p class="small text-muted">Discounts for advance bookings</p>
                                                <div class="mt-2 p-2 bg-warning bg-opacity-10 rounded">
                                                    <small class="text-dark"><strong>Example:</strong> Book 30+ days in advance and get 15% off</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="feature-card small-card">
                                                <div class="feature-icon bg-danger small">
                                                    <i class="las la-bolt"></i>
                                                </div>
                                                <h6 class="small">Last Minute</h6>
                                                <p class="small text-muted">Discounts for same-day bookings</p>
                                                <div class="mt-2 p-2 bg-danger bg-opacity-10 rounded">
                                                    <small class="text-dark"><strong>Example:</strong> Book within 24 hours and get 10% off to fill empty rooms</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="feature-card small-card">
                                                <div class="feature-icon bg-info small">
                                                    <i class="las la-users"></i>
                                                </div>
                                                <h6 class="small">Group Booking</h6>
                                                <p class="small text-muted">Discounts for multiple rooms</p>
                                                <div class="mt-2 p-2 bg-info bg-opacity-10 rounded">
                                                    <small class="text-dark"><strong>Example:</strong> Book 5+ rooms and get 20% off for conferences or events</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="feature-card small-card">
                                                <div class="feature-icon bg-success small">
                                                    <i class="las la-calendar-week"></i>
                                                </div>
                                                <h6 class="small">Extended Stay</h6>
                                                <p class="small text-muted">Discounts for longer stays</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="feature-card small-card">
                                                <div class="feature-icon bg-primary small">
                                                    <i class="las la-calendar-day"></i>
                                                </div>
                                                <h6 class="small">Day of Week</h6>
                                                <p class="small text-muted">Weekday/weekend discounts</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="feature-card small-card">
                                                <div class="feature-icon bg-secondary small">
                                                    <i class="las la-user-tie"></i>
                                                </div>
                                                <h6 class="small">Booking Type</h6>
                                                <p class="small text-muted">Hourly/daily/monthly rates</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Corporate Rates Section -->
                                <div>
                                    <h6 class="text-info mb-3">
                                        <i class="las la-building"></i> Corporate Rates
                                    </h6>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="feature-card">
                                                <div class="feature-icon bg-info">
                                                    <i class="las la-handshake"></i>
                                                </div>
                                                <h6>Contract-Based Rates</h6>
                                                <p class="small text-muted">Special rates for corporate clients with signed contracts.</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="feature-card">
                                                <div class="feature-icon bg-primary">
                                                    <i class="las la-dollar-sign"></i>
                                                </div>
                                                <h6>Fixed or Discount Rates</h6>
                                                <p class="small text-muted">Set fixed prices or percentage discounts for corporate bookings.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="example-card">
                                    <h6 class="text-warning mb-3">
                                        <i class="las la-lightbulb"></i> Examples
                                    </h6>
                                    
                                    <!-- Discount Example -->
                                    <div class="bg-light p-3 rounded mb-3">
                                        <strong class="text-dark">Early Bird Discount</strong><br>
                                        <small class="text-dark">Book 30+ days in advance</small><br>
                                        <span class="badge bg-warning">15% off</span><br><br>
                                        
                                        <strong class="text-dark">Base Rate:</strong> <span class="text-dark">₹8,300/night</span><br>
                                        <strong class="text-dark">Early Bird Rate:</strong> <span class="text-dark">₹7,055/night</span><br>
                                    </div>
                                    
                                    <!-- Corporate Rate Example -->
                                    <div class="bg-light p-3 rounded">
                                        <strong class="text-dark">ABC Corporation</strong><br>
                                        <small class="text-dark">Contract: Jan 2024 - Dec 2024</small><br>
                                        <span class="badge bg-info">Fixed Rate</span><br><br>
                                        
                                        <strong class="text-dark">Standard Rate:</strong> <span class="text-dark">₹8,300/night</span><br>
                                        <strong class="text-dark">Corporate Rate:</strong> <span class="text-dark">₹6,640/night</span><br>
                                    </div>
                                </div>
                                
                                <div class="mt-3 p-3 bg-success bg-opacity-10 rounded">
                                    <h6 class="text-success mb-2">
                                        <i class="las la-chart-line"></i> Revenue Impact
                                    </h6>
                                    <small class="text-dark">
                                        Strategic discounts can increase occupancy rates and overall revenue, even with lower per-night rates.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="las la-times"></i> Close
                </button>
                <a href="{{ route('owner.documentation') }}" class="btn btn-primary" target="_blank">
                    <i class="las la-book-open"></i> View Full Documentation
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .feature-card {
        padding: 1.5rem;
        border: 1px solid #e9ecef;
        border-radius: 0.5rem;
        background: #ffffff;
        height: 100%;
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .feature-card.small-card {
        padding: 1rem;
    }
    
    .feature-card:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }
    
    .feature-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        margin: 0 auto 1rem;
    }
    
    .feature-icon.small {
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
    }
    
    .example-card {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 0.5rem;
        border: 1px solid #e9ecef;
        height: fit-content;
        position: sticky;
        top: 20px;
    }
    
    .progress-stack .progress {
        background-color: #e9ecef;
    }
    
    .list-group-numbered .list-group-item {
        border: 1px solid #e9ecef;
        background: #f8f9fa;
    }
    
    #pricingTabs .nav-link {
        color: #212529;
        border: 1px solid transparent;
        border-bottom: 2px solid transparent;
        font-weight: 500;
    }
    
    #pricingTabs .nav-link.active {
        color: #0d6efd;
        border-bottom-color: #0d6efd;
        background: transparent;
        font-weight: 600;
    }
    
    #pricingTabs .nav-link:hover {
        color: #0d6efd;
        border-bottom-color: #0d6efd;
    }
</style>