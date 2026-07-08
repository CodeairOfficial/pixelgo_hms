<!-- Onboarding Welcome Modal for New Users -->
<div class="modal fade" id="onboardingModal" tabindex="-1" aria-labelledby="onboardingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-light">
                <h5 class="modal-title text-light" id="onboardingModalLabel">
                    <i class="las la-star"></i> Welcome to Your Hotel Management System!
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="las la-hotel text-primary" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">Get Started with Your Hotel Management</h4>
                    <p class="text-muted">We're excited to help you manage your hotel efficiently. Let's get you started!</p>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-primary h-100">
                            <div class="card-body text-center">
                                <i class="las la-book-open text-primary" style="font-size: 2.5rem;"></i>
                                <h6 class="mt-2">Complete Documentation</h6>
                                <p class="text-muted small">Learn how to use every feature of your hotel management system</p>
                                <a href="{{ route('owner.documentation') }}" class="btn btn-primary btn-sm">
                                    <i class="las la-external-link-alt"></i> Read Documentation
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-success h-100">
                            <div class="card-body text-center">
                                <i class="las la-cogs text-success" style="font-size: 2.5rem;"></i>
                                <h6 class="mt-2">Quick Setup</h6>
                                <p class="text-muted small">Set up your hotel details, rooms, and payment systems</p>
                                <a href="{{ route('owner.hotel.setting.index') }}" class="btn btn-success btn-sm">
                                    <i class="las la-cog"></i> Start Setup
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h6><i class="las la-lightbulb text-warning"></i> Quick Tips:</h6>
                    <ul class="list-unstyled">
                        <li><i class="las la-check-circle text-success"></i> Start by configuring your hotel settings and room types</li>
                        <li><i class="las la-check-circle text-success"></i> Set up your payment systems for seamless transactions</li>
                        <li><i class="las la-check-circle text-success"></i> Add your staff members and assign appropriate roles</li>
                        <li><i class="las la-check-circle text-success"></i> Explore the documentation for detailed feature explanations</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="doNotShowAgainBtn" data-bs-dismiss="modal">
                    <i class="las la-eye-slash"></i> Do Not Show Again
                </button>
                <a href="{{ route('owner.documentation') }}" class="btn btn-primary">
                    <i class="las la-book-open"></i> View Full Guide
                </a>
            </div>
        </div>
    </div>
</div>
