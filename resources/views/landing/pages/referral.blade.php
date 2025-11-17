@extends('landing.layouts.master')
@section('title', 'TeliHand Score - Earn Money Sharing Videos')

@section('content')
@php
    use App\Models\MyScore;
    use Illuminate\Support\Arr;
    use Illuminate\Support\Carbon;
    
    $isAuthenticated = auth()->check();
    $userId = auth()->id();
    
    // MyScore data
    $myScore = null;
    $hasMyScore = false;
    $activePlans = [];

    if ($isAuthenticated) {
        $myScore = MyScore::where('user_id', $userId)->first();
        if ($myScore) {
            $hasMyScore = true;
            $activePlans = $myScore->active_plans ?? [];
            if (is_string($activePlans)) {
                $activePlans = json_decode($activePlans, true) ?? [];
            }
        }
    }

    // Mock data for demonstration
    $totalViews = $hasMyScore ? ($myScore->earnings_summary['total_views'] ?? rand(5000, 50000)) : 0;
    $totalEarnings = $hasMyScore ? ($myScore->earnings_summary['total'] ?? rand(100, 2000)) : 0;
    $weeklyEarnings = $hasMyScore ? ($myScore->earnings_summary['weekly'] ?? rand(10, 200)) : 0;
@endphp

<!-- Hero Section -->
<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row align-items-center text-center">
            <div class="col-lg-8 mx-auto">
                <h1 class="display-5 fw-bold mb-3">Start Earning with TeliHand Score</h1>
                <p class="lead mb-4">Share videos and earn money for every 1,000 views. Simple, transparent, and rewarding.</p>
                
                <!-- Quick Stats -->
                @if($hasMyScore && in_array('video_plays', $activePlans))
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="bg-primary bg-opacity-25 rounded-3 p-3">
                            <h3 class="fw-bold text-warning mb-1">{{ number_format($totalViews) }}</h3>
                            <small class="text-white-50">Total Views</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-success bg-opacity-25 rounded-3 p-3">
                            <h3 class="fw-bold text-warning mb-1">${{ number_format($totalEarnings, 2) }}</h3>
                            <small class="text-white-50">Total Earnings</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-info bg-opacity-25 rounded-3 p-3">
                            <h3 class="fw-bold text-warning mb-1">${{ number_format($weeklyEarnings, 2) }}</h3>
                            <small class="text-white-50">This Week</small>
                        </div>
                    </div>
                </div>
                @endif
                
                @guest
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <button type="button" class="btn btn-primary btn-lg px-4" data-bs-toggle="modal" data-bs-target="#referralLoginModal">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Get Started
                    </button>
                    <a href="{{ url('/register') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-person-plus me-2"></i>Create Account
                    </a>
                </div>
                @else
                    @if($hasMyScore && in_array('video_plays', $activePlans))
                    <div class="d-flex flex-wrap gap-3 justify-content-center">
                        <a href="{{ route('referral.dashboard') }}" class="btn btn-success btn-lg px-4">
                            <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                        </a>
                        <a href="{{ route('referral.share') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-share me-2"></i>Get Share Links
                        </a>
                    </div>
                    @else
                    <p class="text-warning fw-semibold">Complete your setup to start earning!</p>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</section>

<!-- Plan Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3 d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="bi bi-play-btn fs-1 text-primary"></i>
                            </div>
                            <h3 class="fw-bold text-dark mb-2">Video Plays Program</h3>
                            <p class="text-muted mb-3">Earn money for every 1,000 video views you generate</p>
                            
                            <!-- Earnings Calculator -->
                            <div class="bg-light rounded-3 p-3 mb-4">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <small class="text-muted d-block">Your Potential Earnings</small>
                                        <h4 class="fw-bold text-success mb-0">$2.00 / 1,000 views</h4>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-success fs-6">High Rate</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Program Features -->
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="text-center">
                                    <i class="bi bi-eye-fill text-primary fs-4 d-block mb-2"></i>
                                    <small class="text-muted">Real-time Tracking</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <i class="bi bi-clock-fill text-success fs-4 d-block mb-2"></i>
                                    <small class="text-muted">Weekly Payouts</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <i class="bi bi-shield-check text-info fs-4 d-block mb-2"></i>
                                    <small class="text-muted">Secure & Reliable</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <i class="bi bi-headset text-warning fs-4 d-block mb-2"></i>
                                    <small class="text-muted">24/7 Support</small>
                                </div>
                            </div>
                        </div>

                        @auth
                            @if($hasMyScore && in_array('video_plays', $activePlans))
                            <div class="alert alert-success text-center">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <strong>You're enrolled!</strong> Start sharing your links to earn money.
                            </div>
                            <div class="d-grid gap-2">
                                <a href="{{ route('referral.dashboard') }}" class="btn btn-success">
                                    <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                                </a>
                            </div>
                            @else
                            <form class="join-plan-form" data-plan="video_plays">
                                @csrf
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label small text-muted" for="terms">
                                        I agree to TeliHand Score's Terms of Service and Privacy Policy
                                    </label>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-rocket-takeoff me-2"></i>Join Program & Start Earning
                                    </button>
                                </div>
                                <div class="form-feedback mt-2 text-center"></div>
                            </form>
                            @endif
                        @else
                        <div class="d-grid">
                            <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#referralLoginModal">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login to Join Program
                            </button>
                        </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="fw-bold mb-3">How It Works</h2>
                <p class="text-muted">Start earning in just 3 simple steps</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="bg-white rounded-3 p-4 shadow-sm h-100">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-person-check fs-2 text-primary"></i>
                    </div>
                    <h5 class="fw-bold">1. Join Program</h5>
                    <p class="text-muted">Sign up and agree to our terms to get started</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="bg-white rounded-3 p-4 shadow-sm h-100">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-link-45deg fs-2 text-success"></i>
                    </div>
                    <h5 class="fw-bold">2. Get Links</h5>
                    <p class="text-muted">Receive your unique referral links to share</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="bg-white rounded-3 p-4 shadow-sm h-100">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-cash-coin fs-2 text-warning"></i>
                    </div>
                    <h5 class="fw-bold">3. Earn Money</h5>
                    <p class="text-muted">Get paid for every 1,000 views on your shared videos</p>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Success Metrics -->
<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <h2 class="fw-bold text-warning">$2M+</h2>
                <p class="text-white-50 mb-0">Total Rewards Paid</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold text-warning">50K+</h2>
                <p class="text-white-50 mb-0">Active Creators</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold text-warning">100M+</h2>
                <p class="text-white-50 mb-0">Video Views</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold text-warning">99%</h2>
                <p class="text-white-50 mb-0">Satisfaction Rate</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="fw-bold mb-3">Creator Success Stories</h2>
                <p class="text-muted">See what our creators are saying</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-person-fill text-primary"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Sarah Chen</h6>
                                <small class="text-muted">Travel Vlogger</small>
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            "Made over $2,000 in my first month sharing travel videos. The platform is incredibly easy to use and payments are always on time."
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-person-fill text-success"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Mike Rodriguez</h6>
                                <small class="text-muted">Gaming Content</small>
                            </div>
                        </div>
                        <p class="text-muted mb-0">
                            "As a gaming content creator, TeliHand Score has been a game-changer. Consistent earnings and great support team."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="fw-bold text-center mb-5">Frequently Asked Questions</h2>
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item border-0 mb-3">
                        <h3 class="accordion-header">
                            <button class="accordion-button border rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How much can I earn per view?
                            </button>
                        </h3>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You earn $2.00 for every 1,000 views generated through your referral links.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-3">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed border rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                When do I get paid?
                            </button>
                        </h3>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Payments are processed weekly every Monday for the previous week's earnings.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-3">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed border rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Is there any cost to join?
                            </button>
                        </h3>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                No, joining TeliHand Score is completely free. You only pay when you withdraw earnings (small processing fee).
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-5 bg-primary text-white text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3">Ready to Start Earning?</h3>
                <p class="mb-4">Join thousands of creators earning with TeliHand Score today.</p>
                @guest
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <button type="button" class="btn btn-light btn-lg px-4" data-bs-toggle="modal" data-bs-target="#referralLoginModal">
                        Start Earning Now
                    </button>
                    <a href="{{ url('/register') }}" class="btn btn-outline-light btn-lg px-4">
                        Create Account
                    </a>
                </div>
                @else
                    @if($hasMyScore && in_array('video_plays', $activePlans))
                    <a href="{{ route('referral.dashboard') }}" class="btn btn-success btn-lg px-4">
                        Go to Dashboard
                    </a>
                    @else
                    <p class="text-warning fw-semibold">Complete your setup to start earning!</p>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</section>

<!-- Login Modal -->
<div class="modal fade" id="referralLoginModal" tabindex="-1" aria-labelledby="referralLoginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="referralLoginModalLabel">Login to TeliHand Score</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="referralLoginForm" method="POST" action="{{ url('/api/v1/auth/login') }}">
                    @csrf
                    <input type="hidden" name="token_name" value="score-login">
                    <div class="mb-3">
                        <label for="referralEmail" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="referralEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="referralPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="referralPassword" name="password" required>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="referralRemember" name="remember">
                            <label class="form-check-label" for="referralRemember">Remember me</label>
                        </div>
                        <a href="{{ url('/forgot-password') }}" class="text-decoration-none small">Forgot password?</a>
                    </div>
                    <div id="referralLoginError" class="alert alert-danger d-none small" role="alert"></div>
                    <button type="submit" class="btn btn-primary w-100">Sign In</button>
                </form>
                <div class="text-center mt-3">
                    <p class="text-muted small mb-0">Don't have an account? <a href="{{ url('/register') }}" class="text-decoration-none">Sign up here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    // Plan Joining System
    const initPlanJoining = () => {
        const joinForms = document.querySelectorAll('.join-plan-form');
        
        joinForms.forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const planId = this.dataset.plan;
                const submitBtn = this.querySelector('button[type="submit"]');
                const feedback = this.querySelector('.form-feedback');
                const checkbox = this.querySelector('input[type="checkbox"]');
                
                if (!checkbox.checked) {
                    feedback.innerHTML = '<div class="alert alert-warning small mb-0">Please agree to the Terms of Service</div>';
                    return;
                }
                
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-arrow-repeat spinner-border spinner-border-sm me-2"></i>Joining...';
                feedback.innerHTML = '';
                
                try {
                    const response = await fetch("{{ url('/referral/join-plan') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            plan_id: planId
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (response.ok) {
                        feedback.innerHTML = '<div class="alert alert-success small mb-0">Successfully joined! Redirecting to dashboard...</div>';
                        setTimeout(() => {
                            window.location.href = data.redirect_url || "{{ route('referral.dashboard') }}";
                        }, 1500);
                    } else {
                        feedback.innerHTML = `<div class="alert alert-danger small mb-0">${data.message || 'Failed to join program'}</div>`;
                    }
                } catch (error) {
                    feedback.innerHTML = '<div class="alert alert-danger small mb-0">Network error. Please try again.</div>';
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });
        });
    };

    // Enhanced Login System
    const initLoginSystem = () => {
        const loginForm = document.getElementById('referralLoginForm');
        if (!loginForm) return;

        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const errorDiv = document.getElementById('referralLoginError');
            const originalText = submitBtn.innerHTML;
            
            errorDiv.classList.add('d-none');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-arrow-repeat spinner-border spinner-border-sm me-2"></i>Signing in...';
            
            try {
                const formData = new FormData(this);
                const response = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('referralLoginModal'));
                    modal.hide();
                    window.location.reload();
                } else {
                    errorDiv.textContent = data.message || 'Login failed. Please check your credentials.';
                    errorDiv.classList.remove('d-none');
                }
            } catch (error) {
                errorDiv.textContent = 'Network error. Please try again.';
                errorDiv.classList.remove('d-none');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    };

    // Initialize all systems
    initPlanJoining();
    initLoginSystem();
});
</script>
@endsection