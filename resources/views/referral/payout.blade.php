@extends('referral.layouts.app')
@section('title', 'Payout - TeliHand Score')

@section('content')
@php
    $availableBalance = $myScore->earnings_summary['available'] ?? 0;
    $canRequestPayout = $availableBalance >= 10;
@endphp

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">Payout</h3>
            <a href="{{ route('referral.payout.history') }}" class="btn btn-outline-primary">
                <i class="bi bi-clock-history me-2"></i>Payout History
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <!-- Balance Summary -->
    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <i class="bi bi-wallet2 text-primary fs-1 mb-3"></i>
                <h4 class="fw-bold">${{ number_format($availableBalance, 2) }}</h4>
                <p class="text-muted mb-0">Available Balance</p>
                @if(!$canRequestPayout)
                <small class="text-warning">Minimum $10 required for payout</small>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <i class="bi bi-cash-coin text-success fs-1 mb-3"></i>
                <h4 class="fw-bold">${{ number_format($myScore->earnings_summary['total'] ?? 0, 2) }}</h4>
                <p class="text-muted mb-0">Total Earnings</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <div class="card-body text-center">
                <i class="bi bi-hourglass-split text-warning fs-1 mb-3"></i>
                <h4 class="fw-bold">${{ number_format($myScore->earnings_summary['pending'] ?? 0, 2) }}</h4>
                <p class="text-muted mb-0">Pending Payout</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Payout Information Form -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-gear me-2"></i>Payout Information
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('referral.payout.store-info') }}" id="payoutInfoForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                        <select class="form-select" id="payment_method" name="payment_method" required>
                            <option value="">Select Payment Method</option>
                            <option value="paypal" {{ old('payment_method', $payoutInfo->payment_method ?? '') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                            <option value="bank_transfer" {{ old('payment_method', $payoutInfo->payment_method ?? '') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="skrill" {{ old('payment_method', $payoutInfo->payment_method ?? '') == 'skrill' ? 'selected' : '' }}>Skrill</option>
                            <option value="payoneer" {{ old('payment_method', $payoutInfo->payment_method ?? '') == 'payoneer' ? 'selected' : '' }}>Payoneer</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="account_name" class="form-label">Account Holder Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="account_name" name="account_name" 
                               value="{{ old('account_name', $payoutInfo->account_name ?? '') }}" 
                               placeholder="Enter account holder name" required>
                    </div>

                    <div class="mb-3">
                        <label for="account_number" class="form-label">
                            <span id="account_label">Account Number</span> <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="account_number" name="account_number" 
                               value="{{ old('account_number', $payoutInfo->account_number ?? '') }}" 
                               placeholder="Enter account number/email" required>
                    </div>

                    <div class="mb-3" id="email_field" style="display: none;">
                        <label for="account_email" class="form-label">Account Email</label>
                        <input type="email" class="form-control" id="account_email" name="account_email" 
                               value="{{ old('account_email', $payoutInfo->account_email ?? '') }}" 
                               placeholder="Enter account email">
                    </div>

                    <div class="row" id="bank_fields" style="display: none;">
                        <div class="col-md-6 mb-3">
                            <label for="bank_name" class="form-label">Bank Name</label>
                            <input type="text" class="form-control" id="bank_name" name="bank_name" 
                                   value="{{ old('bank_name', $payoutInfo->bank_name ?? '') }}" 
                                   placeholder="Enter bank name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="swift_code" class="form-label">SWIFT Code</label>
                            <input type="text" class="form-control" id="swift_code" name="swift_code" 
                                   value="{{ old('swift_code', $payoutInfo->swift_code ?? '') }}" 
                                   placeholder="Enter SWIFT code">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="country" class="form-label">Country</label>
                        <input type="text" class="form-control" id="country" name="country" 
                               value="{{ old('country', $payoutInfo->country ?? '') }}" 
                               placeholder="Enter your country">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-2"></i>Save Payout Information
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Payout Request -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-send-check me-2"></i>Request Payout
                </h5>
            </div>
            <div class="card-body">
                @if($payoutInfo)
                    <form method="POST" action="{{ route('referral.payout.request') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount to Withdraw</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" 
                                       class="form-control" 
                                       id="amount" 
                                       name="amount" 
                                       min="10" 
                                       max="{{ $availableBalance }}"
                                       step="0.01"
                                       value="{{ min($availableBalance, 10) }}"
                                       required>
                            </div>
                            <div class="form-text">
                                Available: ${{ number_format($availableBalance, 2) }} | Minimum: $10.00
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" 
                                      id="notes" 
                                      name="notes" 
                                      rows="2" 
                                      placeholder="Any additional notes for this payout request">{{ old('notes') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <div class="alert alert-info">
                                <h6 class="alert-heading mb-2">
                                    <i class="bi bi-info-circle me-2"></i>Current Payout Method
                                </h6>
                                <strong>{{ ucfirst($payoutInfo->payment_method) }}</strong><br>
                                {{ $payoutInfo->account_name }} - {{ $payoutInfo->account_number }}
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100" 
                                {{ !$canRequestPayout ? 'disabled' : '' }}>
                            <i class="bi bi-send-check me-2"></i>
                            @if($canRequestPayout)
                            Request Payout
                            @else
                            Minimum $10 Required
                            @endif
                        </button>

                        @if(!$canRequestPayout)
                        <div class="alert alert-warning mt-3 mb-0 text-center">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            You need ${{ number_format(10 - $availableBalance, 2) }} more to request payout
                        </div>
                        @endif
                    </form>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-wallet2 text-muted fs-1 mb-3"></i>
                        <h5>Setup Required</h5>
                        <p class="text-muted mb-3">Please set up your payout information first to request payments.</p>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            You need to save your payout information before requesting payments.
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Payout History -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history me-2"></i>Recent Payout Requests
                </h5>
            </div>
            <div class="card-body">
                @if($payoutHistory->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                    <th>Processed Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payoutHistory as $payout)
                                <tr>
                                    <td>{{ $payout->created_at->format('M j, Y') }}</td>
                                    <td class="fw-bold">${{ number_format($payout->amount, 2) }}</td>
                                    <td>{{ ucfirst($payout->payment_method) }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($payout->status == 'approved') bg-success
                                            @elseif($payout->status == 'pending') bg-warning
                                            @elseif($payout->status == 'rejected') bg-danger
                                            @elseif($payout->status == 'processed') bg-info
                                            @else bg-secondary @endif">
                                            {{ ucfirst($payout->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($payout->processed_at)
                                            {{ $payout->processed_at->format('M j, Y') }}
                                        @else
                                            <span class="text-muted">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('referral.payout.history') }}" class="btn btn-outline-primary">
                            View Full History
                        </a>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-receipt fs-1 mb-3"></i>
                        <p>No payout requests yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethod = document.getElementById('payment_method');
    const accountLabel = document.getElementById('account_label');
    const accountNumber = document.getElementById('account_number');
    const emailField = document.getElementById('email_field');
    const bankFields = document.getElementById('bank_fields');
    const accountEmail = document.getElementById('account_email');

    function updateFields() {
        const method = paymentMethod.value;
        
        // Reset all fields
        emailField.style.display = 'none';
        bankFields.style.display = 'none';
        accountEmail.removeAttribute('required');
        
        switch(method) {
            case 'paypal':
            case 'skrill':
            case 'payoneer':
                accountLabel.textContent = 'Email Address';
                accountNumber.placeholder = 'Enter your email address';
                emailField.style.display = 'block';
                accountEmail.setAttribute('required', 'required');
                break;
            case 'bank_transfer':
                accountLabel.textContent = 'Account Number';
                accountNumber.placeholder = 'Enter your bank account number';
                bankFields.style.display = 'block';
                break;
            default:
                accountLabel.textContent = 'Account Number';
                accountNumber.placeholder = 'Enter account number/email';
        }
    }

    paymentMethod.addEventListener('change', updateFields);
    
    // Initialize on page load
    updateFields();

    // Amount slider functionality
    const amountInput = document.getElementById('amount');
    if (amountInput) {
        const availableBalance = {{ $availableBalance }};
        
        amountInput.addEventListener('input', function() {
            if (this.value > availableBalance) {
                this.value = availableBalance;
            }
            if (this.value < 10) {
                this.value = 10;
            }
        });
    }
});
</script>
@endsection