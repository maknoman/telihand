@extends('referral.layouts.app')
@section('title', 'Earnings Guide - TeliHand Score')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Earnings Guide</h4>
            <div class="badge bg-primary fs-6">
                <i class="bi bi-currency-dollar me-1"></i>
                Maximize Your Earnings
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="alert alert-primary">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h6 class="alert-heading mb-1">Your Current Earnings Potential</h6>
                    <p class="mb-0">Based on your current activity, you could earn up to <strong>${{ number_format(($myScore->earnings_summary['monthly'] ?? 0) * 2, 2) }}</strong> per month by following these strategies!</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('referral.share') }}" class="btn btn-primary">
                        <i class="bi bi-rocket-takeoff me-2"></i>Start Earning
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Earnings Breakdown Section -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-pie-chart text-primary me-2"></i>How You Earn Money</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="earning-method-card text-center p-4 border rounded h-100">
                            <div class="method-icon bg-primary bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-play-btn-fill text-primary fs-2"></i>
                            </div>
                            <h5 class="text-primary">Video Views</h5>
                            <h4 class="text-success mb-3">$2.00 / 1,000 views</h4>
                            <p class="text-muted">Earn money every time someone watches videos through your shared links</p>
                            <div class="mt-3">
                                <span class="badge bg-primary">Primary Income</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="earning-method-card text-center p-4 border rounded h-100">
                            <div class="method-icon bg-success bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-people-fill text-success fs-2"></i>
                            </div>
                            <h5 class="text-success">Direct Referrals</h5>
                            <h4 class="text-success mb-3">10% Commission</h4>
                            <p class="text-muted">Earn 10% of everything your direct referrals make from their video views</p>
                            <div class="mt-3">
                                <span class="badge bg-success">Passive Income</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="earning-method-card text-center p-4 border rounded h-100">
                            <div class="method-icon bg-info bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-diagram-3 text-info fs-2"></i>
                            </div>
                            <h5 class="text-info">Secondary Referrals</h5>
                            <h4 class="text-success mb-3">5% Commission</h4>
                            <p class="text-muted">Earn 5% from the referrals of your direct referrals (level 2)</p>
                            <div class="mt-3">
                                <span class="badge bg-info">Network Effect</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="earning-method-card text-center p-4 border rounded h-100">
                            <div class="method-icon bg-warning bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-award text-warning fs-2"></i>
                            </div>
                            <h5 class="text-warning">Performance Bonuses</h5>
                            <h4 class="text-success mb-3">Up to $500</h4>
                            <p class="text-muted">Monthly bonuses for top performers and achievement milestones</p>
                            <div class="mt-3">
                                <span class="badge bg-warning">Bonus Income</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earning Strategies by Level -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-graph-up-arrow text-success me-2"></i>Earning Strategies by Experience Level</h6>
            </div>
            <div class="card-body">
                <!-- Beginner Strategies -->
                <div class="strategy-level mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-success me-2">Beginner</span>
                        <h5 class="mb-0 text-success">Start Here - Basic Strategies</h5>
                    </div>
                    <div class="row">
                        @foreach($earningStrategies['beginner'] as $strategy)
                        <div class="col-md-6 mb-4">
                            <div class="strategy-card border rounded p-4 h-100">
                                <h6 class="text-success">{{ $strategy['title'] }}</h6>
                                <p class="text-muted small mb-3">{{ $strategy['description'] }}</p>
                                <ul class="list-unstyled small mb-3">
                                    @foreach($strategy['tips'] as $tip)
                                    <li class="mb-1"><i class="bi bi-check text-success me-2"></i>{{ $tip }}</li>
                                    @endforeach
                                </ul>
                                <div class="earning-potential bg-success bg-opacity-10 rounded p-2 text-center">
                                    <small class="text-success fw-bold">Potential: {{ $strategy['potential_earnings'] }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Intermediate Strategies -->
                <div class="strategy-level mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-warning me-2">Intermediate</span>
                        <h5 class="mb-0 text-warning">Scale Up - Advanced Techniques</h5>
                    </div>
                    <div class="row">
                        @foreach($earningStrategies['intermediate'] as $strategy)
                        <div class="col-md-6 mb-4">
                            <div class="strategy-card border rounded p-4 h-100">
                                <h6 class="text-warning">{{ $strategy['title'] }}</h6>
                                <p class="text-muted small mb-3">{{ $strategy['description'] }}</p>
                                <ul class="list-unstyled small mb-3">
                                    @foreach($strategy['tips'] as $tip)
                                    <li class="mb-1"><i class="bi bi-check text-success me-2"></i>{{ $tip }}</li>
                                    @endforeach
                                </ul>
                                <div class="earning-potential bg-warning bg-opacity-10 rounded p-2 text-center">
                                    <small class="text-warning fw-bold">Potential: {{ $strategy['potential_earnings'] }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Advanced Strategies -->
                <div class="strategy-level">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-danger me-2">Advanced</span>
                        <h5 class="mb-0 text-danger">Expert Level - Maximum Earnings</h5>
                    </div>
                    <div class="row">
                        @foreach($earningStrategies['advanced'] as $strategy)
                        <div class="col-md-6 mb-4">
                            <div class="strategy-card border rounded p-4 h-100">
                                <h6 class="text-danger">{{ $strategy['title'] }}</h6>
                                <p class="text-muted small mb-3">{{ $strategy['description'] }}</p>
                                <ul class="list-unstyled small mb-3">
                                    @foreach($strategy['tips'] as $tip)
                                    <li class="mb-1"><i class="bi bi-check text-success me-2"></i>{{ $tip }}</li>
                                    @endforeach
                                </ul>
                                <div class="earning-potential bg-danger bg-opacity-10 rounded p-2 text-center">
                                    <small class="text-danger fw-bold">Potential: {{ $strategy['potential_earnings'] }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Platform-Specific Tips -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-share text-info me-2"></i>Platform-Specific Sharing Strategies</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($platformTips as $platformKey => $platform)
                    <div class="col-lg-6 mb-4">
                        <div class="platform-card border rounded p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="platform-icon bg-{{ $platformKey }} bg-opacity-10 rounded p-2 me-3">
                                    <i class="bi bi-{{ $platformKey }} text-{{ $platformKey }} fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $platform['name'] }}</h6>
                                    <small class="text-muted">Best for: {{ $platform['best_for'] }}</small>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <strong class="d-block mb-2">Top Tips:</strong>
                                <ul class="list-unstyled small">
                                    @foreach($platform['tips'] as $tip)
                                    <li class="mb-1"><i class="bi bi-lightbulb text-warning me-2"></i>{{ $tip }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            
                            <div class="row text-center">
                                <div class="col-6">
                                    <small class="text-muted d-block">Optimal Content</small>
                                    <span class="badge bg-primary">{{ $platform['optimal_content'] }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Potential Views</small>
                                    <span class="badge bg-success">{{ $platform['potential_views'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Earnings Calculator -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-calculator text-success me-2"></i>Earnings Calculator</h6>
            </div>
            <div class="card-body">
                <div class="calculator-form">
                    <div class="mb-3">
                        <label class="form-label">Daily Video Views</label>
                        <input type="number" class="form-control" id="dailyViews" value="1000" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Direct Referrals</label>
                        <input type="number" class="form-control" id="directReferrals" value="5" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Secondary Referrals</label>
                        <input type="number" class="form-control" id="secondaryReferrals" value="10" min="0">
                    </div>
                    <button class="btn btn-primary w-100 mb-3" onclick="calculateEarnings()">
                        Calculate Earnings
                    </button>
                    
                    <div id="calculationResults" class="d-none">
                        <hr>
                        <h6 class="text-center mb-3">Projected Monthly Earnings</h6>
                        <div class="results-grid">
                            <div class="result-item text-center p-2 border rounded mb-2">
                                <small class="text-muted d-block">Video Views</small>
                                <strong class="text-primary" id="viewsEarning">$0.00</strong>
                            </div>
                            <div class="result-item text-center p-2 border rounded mb-2">
                                <small class="text-muted d-block">Direct Referrals</small>
                                <strong class="text-success" id="directEarning">$0.00</strong>
                            </div>
                            <div class="result-item text-center p-2 border rounded mb-2">
                                <small class="text-muted d-block">Secondary Referrals</small>
                                <strong class="text-info" id="secondaryEarning">$0.00</strong>
                            </div>
                            <div class="result-item text-center p-2 border rounded bg-light">
                                <small class="text-muted d-block">Total Monthly</small>
                                <strong class="text-success fs-5" id="totalEarning">$0.00</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Stories -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-trophy text-danger me-2"></i>Success Stories</h6>
            </div>
            <div class="card-body">
                <div class="success-stories">
                    @foreach($successStories as $story)
                    <div class="story-item mb-4 pb-3 border-bottom">
                        <div class="d-flex align-items-center mb-2">
                            <div class="avatar bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="bi bi-person text-primary"></i>
                            </div>
                            <div>
                                <strong class="d-block">{{ $story['name'] }}</strong>
                                <small class="text-success fw-bold">{{ $story['earnings'] }}</small>
                            </div>
                        </div>
                        
                        <div class="mb-2">
                            <span class="badge bg-info">{{ $story['strategy'] }}</span>
                            <span class="badge bg-secondary">{{ $story['timeline'] }}</span>
                        </div>
                        
                        <p class="text-muted small mb-2">{{ $story['story'] }}</p>
                        
                        <div class="platform-tags">
                            @foreach($story['platforms'] as $platform)
                            <span class="badge bg-light text-dark border me-1 mb-1">{{ $platform }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Quick Action Steps -->
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-lightning-charge text-warning me-2"></i>Quick Start Guide</h6>
            </div>
            <div class="card-body">
                <div class="action-steps">
                    <div class="action-item d-flex align-items-start mb-3">
                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 mt-1" style="width: 30px; height: 30px;">
                            <small class="fw-bold">1</small>
                        </div>
                        <div>
                            <strong class="d-block">Create Shareable Links</strong>
                            <small class="text-muted">Go to Drive and generate links from your videos</small>
                        </div>
                    </div>
                    
                    <div class="action-item d-flex align-items-start mb-3">
                        <div class="step-number bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3 mt-1" style="width: 30px; height: 30px;">
                            <small class="fw-bold">2</small>
                        </div>
                        <div>
                            <strong class="d-block">Share on 3+ Platforms</strong>
                            <small class="text-muted">Start with Facebook, WhatsApp, and Telegram</small>
                        </div>
                    </div>
                    
                    <div class="action-item d-flex align-items-start mb-3">
                        <div class="step-number bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3 mt-1" style="width: 30px; height: 30px;">
                            <small class="fw-bold">3</small>
                        </div>
                        <div>
                            <strong class="d-block">Track Performance</strong>
                            <small class="text-muted">Use analytics to optimize your strategy</small>
                        </div>
                    </div>
                    
                    <div class="action-item d-flex align-items-start">
                        <div class="step-number bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3 mt-1" style="width: 30px; height: 30px;">
                            <small class="fw-bold">4</small>
                        </div>
                        <div>
                            <strong class="d-block">Scale Up</strong>
                            <small class="text-muted">Add more platforms and build referrals</small>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('referral.share') }}" class="btn btn-primary w-100">
                        <i class="bi bi-play-circle me-2"></i>Start Earning Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function calculateEarnings() {
    const dailyViews = parseInt(document.getElementById('dailyViews').value) || 0;
    const directReferrals = parseInt(document.getElementById('directReferrals').value) || 0;
    const secondaryReferrals = parseInt(document.getElementById('secondaryReferrals').value) || 0;
    
    // Calculate monthly earnings
    const monthlyViews = dailyViews * 30;
    const viewsEarning = (monthlyViews / 1000) * 2.00;
    
    // Assuming each referral brings in similar view counts
    const referralViews = dailyViews * 0.5; // 50% of referrer's views
    const directEarning = (directReferrals * (referralViews * 30 / 1000) * 2.00) * 0.10;
    const secondaryEarning = (secondaryReferrals * (referralViews * 30 / 1000) * 2.00) * 0.05;
    
    const totalEarning = viewsEarning + directEarning + secondaryEarning;
    
    // Update results
    document.getElementById('viewsEarning').textContent = '$' + viewsEarning.toFixed(2);
    document.getElementById('directEarning').textContent = '$' + directEarning.toFixed(2);
    document.getElementById('secondaryEarning').textContent = '$' + secondaryEarning.toFixed(2);
    document.getElementById('totalEarning').textContent = '$' + totalEarning.toFixed(2);
    
    // Show results
    document.getElementById('calculationResults').classList.remove('d-none');
}

// Initialize calculator with current user data
document.addEventListener('DOMContentLoaded', function() {
    // Set calculator values based on user's current performance
    const currentScore = {{ $myScore->score ?? 0 }};
    const currentReferrals = {{ $myScore->total_referrals ?? 0 }};
    
    if (currentScore > 0) {
        const estimatedDailyViews = Math.max(100, Math.floor(currentScore / 30));
        document.getElementById('dailyViews').value = estimatedDailyViews;
    }
    
    if (currentReferrals > 0) {
        document.getElementById('directReferrals').value = currentReferrals;
        document.getElementById('secondaryReferrals').value = currentReferrals * 2;
    }
    
    // Calculate initial earnings
    calculateEarnings();
});
</script>

<style>
.earning-method-card:hover,
.strategy-card:hover,
.platform-card:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.strategy-level {
    border-left: 4px solid;
    padding-left: 20px;
}

.strategy-level:first-child {
    border-left-color: #28a745;
}

.strategy-level:nth-child(2) {
    border-left-color: #ffc107;
}

.strategy-level:last-child {
    border-left-color: #dc3545;
}

.results-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
}

.action-item:hover {
    background-color: #f8f9fa;
    border-radius: 8px;
    padding: 8px;
    margin: -8px;
    transition: all 0.3s ease;
}

.story-item:hover {
    transform: translateX(5px);
    transition: transform 0.3s ease;
}

/* Platform-specific colors */
.bg-facebook { background-color: #1877f2 !important; }
.text-facebook { color: #1877f2 !important; }

.bg-twitter { background-color: #1da1f2 !important; }
.text-twitter { color: #1da1f2 !important; }

.bg-whatsapp { background-color: #25d366 !important; }
.text-whatsapp { color: #25d366 !important; }

.bg-telegram { background-color: #0088cc !important; }
.text-telegram { color: #0088cc !important; }

.bg-reddit { background-color: #ff4500 !important; }
.text-reddit { color: #ff4500 !important; }
</style>

@endsection