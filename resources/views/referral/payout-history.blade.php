@extends('referral.layouts.app')
@section('title', 'Payout History - TeliHand Score')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">Payout History</h3>
            <a href="{{ route('referral.payout') }}" class="btn btn-primary">
                <i class="bi bi-arrow-left me-2"></i>Back to Payout
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Your Payout Requests</h5>
            </div>
            <div class="card-body">
                @if($payoutHistory->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Request Date</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Status</th>
                                    <th>Processed Date</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payoutHistory as $payout)
                                <tr>
                                    <td>{{ $payout->created_at->format('M j, Y H:i') }}</td>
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
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($payout->notes)
                                            <small class="text-muted">{{ Str::limit($payout->notes, 30) }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($payoutHistory->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $payoutHistory->links() }}
                    </div>
                    @endif
                @else
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-receipt fs-1 mb-3"></i>
                        <h5>No Payout History</h5>
                        <p class="mb-0">You haven't made any payout requests yet.</p>
                        <a href="{{ route('referral.payout') }}" class="btn btn-primary mt-3">
                            Request Your First Payout
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection