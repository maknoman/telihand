@extends('referral.layouts.app')
@section('title', 'My Plan - TeliHand Score')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">My Referral Plan</h4>
            <div class="badge bg-success fs-6">
                <i class="bi bi-patch-check me-1"></i>
                Active
            </div>
        </div>
        
        <!-- Current Plan Status -->
        <div class="alert alert-success">
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle me-3 fs-4"></i>
                <div>
                    <h6 class="alert-heading mb-1">You're enrolled in the Video Plays Plan!</h6>
                    <p class="mb-0">Earn $2.00 for every 1,000 video views from your shared links. Your earnings update in real-time.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Current Plan Details -->
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-graph-up text-primary me-2"></i>Current Plan Details</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="plan-feature-card h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="feature-icon bg-primary bg-opacity-10 rounded p-3 me-3">
                                    <i class="bi bi-play-btn-fill text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Video Plays</h6>
                                    <p class="text-muted mb-0">Earn from video views</p>
                                </div>
                            </div>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    $2.00 per 1,000 views
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Real-time tracking
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Unlimited sharing
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="plan-feature-card h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="feature-icon bg-success bg-opacity-10 rounded p-3 me-3">
                                    <i class="bi bi-people-fill text-success fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Referral Program</h6>
                                    <p class="text-muted mb-0">Earn from referrals</p>
                                </div>
                            </div>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    10% commission on referrals
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Multi-level earnings
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Lifetime commissions
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Performance Metrics -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="border-bottom pb-2 mb-3">Plan Performance</h6>
                        <div class="row text-center g-2">
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <div class="text-primary fw-bold fs-4">{{ number_format($myScore->score) }}</div>
                                    <small class="text-muted">Total Points</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <div class="text-success fw-bold fs-4">{{ number_format($myScore->total_referrals) }}</div>
                                    <small class="text-muted">Total Referrals</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <div class="text-warning fw-bold fs-4">${{ number_format($myScore->earnings_summary['total'] ?? 0, 2) }}</div>
                                    <small class="text-muted">Total Earnings</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Earnings Breakdown -->
        <div class="card mt-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-currency-dollar text-warning me-2"></i>Earnings Breakdown</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="earnings-card">
                            <h6 class="text-primary mb-3">Video Plays Earnings</h6>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: 75%"></div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Current Cycle</span>
                                <span class="fw-bold">${{ number_format(($myScore->earnings_summary['monthly'] ?? 0) * 0.75, 2) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="earnings-card">
                            <h6 class="text-success mb-3">Referral Earnings</h6>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: 45%"></div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Current Cycle</span>
                                <span class="fw-bold">${{ number_format(($myScore->earnings_summary['monthly'] ?? 0) * 0.25, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Earning Type</th>
                                        <th>Rate</th>
                                        <th>This Month</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <i class="bi bi-play-btn text-primary me-2"></i>
                                            <span class="d-none d-md-inline">Video Views</span>
                                            <span class="d-md-none">Views</span>
                                        </td>
                                        <td>
                                            <span class="d-none d-md-inline">$2.00 / 1,000 views</span>
                                            <span class="d-md-none">$2/1k</span>
                                        </td>
                                        <td>${{ number_format(($myScore->earnings_summary['monthly'] ?? 0) * 0.75, 2) }}</td>
                                        <td>${{ number_format(($myScore->earnings_summary['total'] ?? 0) * 0.75, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <i class="bi bi-people text-success me-2"></i>
                                            <span class="d-none d-md-inline">Direct Referrals</span>
                                            <span class="d-md-none">Direct</span>
                                        </td>
                                        <td>10%</td>
                                        <td>${{ number_format(($myScore->earnings_summary['monthly'] ?? 0) * 0.15, 2) }}</td>
                                        <td>${{ number_format(($myScore->earnings_summary['total'] ?? 0) * 0.15, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <i class="bi bi-diagram-3 text-info me-2"></i>
                                            <span class="d-none d-md-inline">Secondary Referrals</span>
                                            <span class="d-md-none">Secondary</span>
                                        </td>
                                        <td>5%</td>
                                        <td>${{ number_format(($myScore->earnings_summary['monthly'] ?? 0) * 0.10, 2) }}</td>
                                        <td>${{ number_format(($myScore->earnings_summary['total'] ?? 0) * 0.10, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar - Available Plans & Actions -->
    <div class="col-xl-4 col-lg-5 mb-4">
        <!-- Available Plans -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-lightning text-warning me-2"></i>Available Plans</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <div class="list-group-item bg-success bg-opacity-10">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Video Plays Plan</h6>
                                <p class="text-muted mb-1 small">Earn from video views</p>
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Active
                                </span>
                            </div>
                            <div class="text-end ms-2">
                                <div class="fw-bold text-success">$2.00</div>
                                <small class="text-muted">per 1k views</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">New Users Plan</h6>
                                <p class="text-muted mb-1 small">Earn from new signups</p>
                                <span class="badge bg-warning">
                                    <i class="bi bi-clock me-1"></i>Coming Soon
                                </span>
                            </div>
                            <div class="text-end ms-2">
                                <div class="fw-bold text-success">$5.00</div>
                                <small class="text-muted">per referral</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Premium Plan</h6>
                                <p class="text-muted mb-1 small">Enhanced earnings</p>
                                <span class="badge bg-warning">
                                    <i class="bi bi-clock me-1"></i>Coming Soon
                                </span>
                            </div>
                            <div class="text-end ms-2">
                                <div class="fw-bold text-muted">$9.99</div>
                                <small class="text-muted">per month</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-lightning-charge text-primary me-2"></i>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('referral.share') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-share me-2"></i>Share Links
                    </a>
                    <a href="{{ route('referral.guide') }}" class="btn btn-outline-success">
                        <i class="bi bi-cash-coin me-2"></i>Earning Guide
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Payout Information -->
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-wallet2 text-success me-2"></i>Payout Details</h6>
            </div>
            <div class="card-body">
                <div class="payout-info">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Next Payout:</span>
                        <span class="fw-bold text-success">
                            ${{ number_format($myScore->payout_details['next_payout_amount'] ?? 0, 2) }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Date:</span>
                        <span class="text-end">{{ \Carbon\Carbon::parse($myScore->payout_details['next_payout_date'] ?? now()->addWeek())->format('M j, Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Method:</span>
                        <span class="badge bg-info">{{ $myScore->payout_details['method'] ?? 'Pending' }}</span>
                    </div>
                    
                    @if($myScore->canWithdraw())
                    <button class="btn btn-success w-100 btn-lg">
                        <i class="bi bi-cash-coin me-2"></i>Withdraw Funds
                    </button>
                    @else
                    <div class="alert alert-warning text-center py-2 mb-0">
                        <small>
                            <i class="bi bi-info-circle me-1"></i>
                            Minimum $100 required for withdrawal
                        </small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Quick Stats -->
<div class="row d-lg-none">
    <div class="col-12">
        <div class="card">
            <div class="card-body py-3">
                <div class="row text-center g-2">
                    <div class="col-4">
                        <div class="border rounded p-2 bg-light">
                            <div class="text-primary fw-bold fs-5">{{ number_format($myScore->score) }}</div>
                            <small class="text-muted">Points</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-2 bg-light">
                            <div class="text-success fw-bold fs-5">{{ number_format($myScore->total_referrals) }}</div>
                            <small class="text-muted">Referrals</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-2 bg-light">
                            <div class="text-warning fw-bold fs-5">${{ number_format($myScore->earnings_summary['total'] ?? 0, 2) }}</div>
                            <small class="text-muted">Earnings</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.plan-feature-card {
    padding: 1rem;
    border-radius: 12px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.plan-feature-card:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.feature-icon {
    min-width: 60px;
}

.earnings-card {
    padding: 1rem;
    border-radius: 8px;
    background: #f8f9fa;
}

@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .btn-lg {
        padding: 0.75rem 1rem;
        font-size: 1rem;
    }
    
    .fs-4 {
        font-size: 1.5rem !important;
    }
    
    .list-group-item {
        padding: 1rem 0.75rem;
    }
}

@media (max-width: 576px) {
    .card-body {
        padding: 0.75rem;
    }
    
    .table {
        font-size: 0.8rem;
    }
    
    .feature-icon {
        min-width: 50px;
        padding: 0.75rem !important;
    }
    
    .feature-icon .fs-4 {
        font-size: 1.25rem !important;
    }
    
    .alert .fs-4 {
        font-size: 1.5rem !important;
    }
    
    h4 {
        font-size: 1.5rem;
    }
    
    h6 {
        font-size: 1rem;
    }
}

/* Ensure proper spacing on mobile */
.mb-4 {
    margin-bottom: 1.5rem !important;
}

@media (max-width: 576px) {
    .mb-4 {
        margin-bottom: 1rem !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile optimization
    function optimizeForMobile() {
        if (window.innerWidth < 576) {
            // Add mobile-specific optimizations here if needed
            document.querySelectorAll('.card').forEach(card => {
                card.classList.add('shadow-sm');
            });
        }
    }
    
    // Initial optimization
    optimizeForMobile();
    
    // Re-optimize on resize
    window.addEventListener('resize', optimizeForMobile);
    
    // Handle withdrawal button click
    const withdrawBtn = document.querySelector('.btn-success[class*="withdraw"]');
    if (withdrawBtn) {
        withdrawBtn.addEventListener('click', function() {
            const amount = {{ $myScore->getAvailableBalance() }};
            if (confirm(`Are you sure you want to withdraw $${amount}?`)) {
                // Simulate withdrawal process
                this.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Processing...';
                this.disabled = true;
                
                // In a real app, you would make an API call here
                setTimeout(() => {
                    alert('Withdrawal request submitted successfully!');
                    this.innerHTML = '<i class="bi bi-cash-coin me-2"></i>Withdraw Funds';
                    this.disabled = false;
                }, 2000);
            }
        });
    }
});
</script>

@endsection