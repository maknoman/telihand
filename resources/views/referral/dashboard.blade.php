@extends('referral.layouts.app')
@section('title', 'Dashboard - TeliHand Score')

@section('content')
@php
    $availableBalance = $myScore->earnings_summary['available'] ?? 0;
    $canRequestPayout = $availableBalance >= 10;
@endphp

<div class="row">
    <!-- Balance Card -->
    <div class="col-12">
        <div class="balance-card p-3 p-md-4 mb-4">
            <div class="row align-items-center">
                <div class="col-md-8 mb-3 mb-md-0">
                    <h3 class="mb-2 fs-4 fs-md-3">Balance: ${{ number_format($availableBalance, 2) }}</h3>
                    <p class="mb-0 opacity-75">
                        @if($canRequestPayout)
                        You can request payout for your earnings!
                        @else
                        You need ${{ number_format(10 - $availableBalance, 2) }} more to request payout
                        @endif
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('referral.payout') }}" class="btn btn-light btn-lg w-100 w-md-auto">
                        <i class="bi bi-wallet2 me-2"></i>
                        @if($canRequestPayout)
                        Request Payout
                        @else
                        Withdraw
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body text-center p-3">
                <i class="bi bi-eye-fill text-primary fs-1 mb-2 mb-md-3"></i>
                <h4 class="fw-bold fs-5 fs-md-4">{{ number_format($myScore->total_view) }}</h4>
                <p class="text-muted mb-0 small">Total Views</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body text-center p-3">
                <i class="bi bi-people-fill text-success fs-1 mb-2 mb-md-3"></i>
                <h4 class="fw-bold fs-5 fs-md-4">{{ number_format($myScore->total_referrals) }}</h4>
                <p class="text-muted mb-0 small">Referrals</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body text-center p-3">
                <i class="bi bi-cash-coin text-warning fs-1 mb-2 mb-md-3"></i>
                <h4 class="fw-bold fs-5 fs-md-4">${{ number_format($myScore->earnings_summary['total'] ?? 0, 2) }}</h4>
                <p class="text-muted mb-0 small">Total Earnings</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body text-center p-3">
                <i class="bi bi-graph-up-arrow text-info fs-1 mb-2 mb-md-3"></i>
                <h4 class="fw-bold fs-5 fs-md-4">{{ number_format($myScore->score) }}</h4>
                <p class="text-muted mb-0 small">Score</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Activity -->
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="card-title mb-0 fs-6 fs-md-5">Credited Bonus Record</h5>
                <span class="badge bg-primary">Last 3 Months</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0">Date</th>
                                <th class="border-0">Reward Type</th>
                                <th class="border-0">Description</th>
                                <th class="border-0 text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4 border-0">
                                    No credited bonus records found for the last 3 months
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0">
                <small class="text-muted">Only records of the last 3 months are displayed</small>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-xl-4 col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fs-6 fs-md-5">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('referral.share') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-share me-2"></i>Get Share Links
                    </a>
                    <a href="{{ route('referral.plan') }}" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-card-checklist me-2"></i>View Plan
                    </a>
                    <a href="{{ route('referral.payout') }}" class="btn btn-outline-success btn-lg">
                        <i class="bi bi-wallet2 me-2"></i>
                        @if($canRequestPayout)
                        Request Payout
                        @else
                        Withdraw
                        @endif
                    </a>
                </div>

                <hr class="my-3">

                <div class="mt-3">
                    <h6 class="fw-bold">Get the App</h6>
                    <div class="d-grid gap-2 mt-2">
                        <button class="btn btn-outline-dark">
                            <i class="bi bi-phone me-2"></i>TeliHand App
                        </button>
                        <button class="btn btn-outline-secondary">
                            <i class="bi bi-currency-dollar me-2"></i>Pay Rate
                        </button>
                    </div>
                </div>

                <hr class="my-3">

                <div class="mt-3">
                    <h6 class="fw-bold">Need Help?</h6>
                    <p class="small text-muted mb-2">
                        Check our earning guide for tips on maximizing your rewards.
                    </p>
                    <a href="{{ route('referral.guide') }}" class="btn btn-outline-info btn-sm w-100">
                        <i class="bi bi-question-circle me-1"></i>View Guide
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Quick Stats -->
<div class="row d-md-none">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white py-2">
                <h6 class="card-title mb-0 fs-6">Weekly Summary</h6>
            </div>
            <div class="card-body py-2">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="border-end">
                            <div class="text-primary fw-bold fs-6">+5</div>
                            <small class="text-muted">This Week</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border-end">
                            <div class="text-success fw-bold fs-6">$12.50</div>
                            <small class="text-muted">Earned</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-warning fw-bold fs-6">3</div>
                        <small class="text-muted">Referrals</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection