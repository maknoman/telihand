@extends('referral.layouts.app')
@section('title', 'Share Links - TeliHand Score')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Shareable Links</h4>
            <div class="badge bg-{{ count($referralLinks) > 0 ? 'success' : 'secondary' }} fs-6">
                <i class="bi bi-link-45deg me-1"></i>
                {{ count($referralLinks) }} Active Links
            </div>
        </div>
        
        @if(count($referralLinks) > 0)
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Share these links to earn $2.00 for every 1,000 video views. Track your performance in real-time!
        </div>
        @else
        <!-- Instructions for creating shareable links -->
        <div class="card border-warning">
            <div class="card-header bg-warning bg-opacity-10">
                <h6 class="mb-0 text-warning">
                    <i class="bi bi-lightbulb me-2"></i>How to Create Shareable Links
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h6>Follow these steps to create your first shareable link:</h6>
                        <ol class="list-group list-group-numbered">
                            <li class="list-group-item border-0 px-0">
                                <strong>Go to Drive/Files</strong>
                                <p class="mb-1 text-muted">Navigate to your drive or files section</p>
                            </li>
                            <li class="list-group-item border-0 px-0">
                                <strong>Select a Video</strong>
                                <p class="mb-1 text-muted">Choose the video you want to share and earn from</p>
                            </li>
                            <li class="list-group-item border-0 px-0">
                                <strong>Create Shareable Link</strong>
                                <p class="mb-1 text-muted">Use the "Share" or "Get Link" option to generate a shareable URL</p>
                            </li>
                            <li class="list-group-item border-0 px-0">
                                <strong>Start Earning</strong>
                                <p class="mb-1 text-muted">Share the generated link and earn $2.00 per 1,000 views</p>
                            </li>
                        </ol>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <i class="bi bi-folder2-open display-4 text-primary mb-3"></i>
                                <h6>Ready to Start Earning?</h6>
                                <p class="small text-muted mb-3">Create your first shareable link from your drive</p>
                                <a href="{{ url('/drive') }}" class="btn btn-primary">
                                    <i class="bi bi-arrow-right me-2"></i>Go to Drive
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Tips -->
                <div class="mt-4">
                    <h6 class="text-primary">
                        <i class="bi bi-rocket me-2"></i>Pro Tips for Maximum Earnings
                    </h6>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Share high-quality, engaging video content
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Use different links for different platforms
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Share consistently for better results
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Track which links perform best
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Optimize your sharing schedule
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Test different types of content
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@if(count($referralLinks) > 0)
<div class="row">
    @foreach($referralLinks as $link)
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $link['name'] }}</h6>
                <div>
                    <span class="badge bg-{{ $link['type'] === 'video' ? 'primary' : ($link['type'] === 'embed' ? 'success' : 'info') }} me-1">
                        {{ ucfirst($link['type']) }}
                    </span>
                    @if($link['expires_at'])
                    <span class="badge bg-warning">Expires: {{ \Carbon\Carbon::parse($link['expires_at'])->format('M j') }}</span>
                    @else
                    <span class="badge bg-success">Never Expires</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <!-- Link Information -->
                <div class="mb-3">
                    <label class="form-label small text-muted">Share this link:</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="{{ $link['url'] }}" readonly id="link-{{ $link['id'] }}">
                        <button class="btn btn-outline-primary copy-link" data-target="link-{{ $link['id'] }}">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                   
                </div>

                <!-- Link Settings -->
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted d-block">Permissions:</small>
                        <div>
                            @if($link['allow_download'])
                            <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25">
                                <i class="bi bi-download me-1"></i>Download
                            </span>
                            @endif
                            @if($link['allow_edit'])
                            <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Created:</small>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($link['created_at'])->format('M j, Y') }}</small>
                    </div>
                </div>

                <!-- Performance Stats -->
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <div class="text-primary fw-bold">{{ number_format($link['clicks']) }}</div>
                            <small class="text-muted">Clicks</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <div class="text-success fw-bold">{{ number_format($link['conversions']) }}</div>
                            <small class="text-muted">Conversions</small>
                        </div>
                    </div>
                </div>

                <!-- Share Buttons -->
                <div class="mt-3">
                    <label class="form-label small text-muted">Share to:</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-sm btn-outline-primary share-btn" data-url="{{ $link['url'] }}" data-platform="facebook">
                            <i class="bi bi-facebook me-1"></i>Facebook
                        </button>
                        <button class="btn btn-sm btn-outline-info share-btn" data-url="{{ $link['url'] }}" data-platform="twitter">
                            <i class="bi bi-twitter me-1"></i>Twitter
                        </button>
                        <button class="btn btn-sm btn-outline-success share-btn" data-url="{{ $link['url'] }}" data-platform="whatsapp">
                            <i class="bi bi-whatsapp me-1"></i>WhatsApp
                        </button>
                        <button class="btn btn-sm btn-outline-dark share-btn" data-url="{{ $link['url'] }}" data-platform="telegram">
                            <i class="bi bi-telegram me-1"></i>Telegram
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Link Management Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-gear text-primary me-2"></i>Link Management</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Link Analytics</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-graph-up text-success me-2"></i>Track clicks and conversions in real-time</li>
                            <li class="mb-2"><i class="bi bi-eye text-info me-2"></i>Monitor which links perform best</li>
                            <li class="mb-2"><i class="bi bi-currency-dollar text-warning me-2"></i>Earnings update automatically</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Best Practices</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Use different links for different platforms</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Share consistently for better results</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Test different types of content</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Create More Links CTA -->
                <div class="mt-4 p-3 bg-light rounded">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Want to create more shareable links?</h6>
                            <p class="mb-0 text-muted">Go to your drive to create additional links from your videos</p>
                        </div>
                        <a href="{{ url('/drive') }}" class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle me-2"></i>Create New Link
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Copy link functionality
    document.querySelectorAll('.copy-link').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            
            input.select();
            input.setSelectionRange(0, 99999);
            
            navigator.clipboard.writeText(input.value).then(() => {
                const originalHTML = this.innerHTML;
                this.innerHTML = '<i class="bi bi-check"></i>';
                this.classList.remove('btn-outline-primary');
                this.classList.add('btn-success');
                
                setTimeout(() => {
                    this.innerHTML = originalHTML;
                    this.classList.remove('btn-success');
                    this.classList.add('btn-outline-primary');
                }, 2000);
            });
        });
    });

    // Share functionality
    document.querySelectorAll('.share-btn').forEach(button => {
        button.addEventListener('click', function() {
            const url = encodeURIComponent(this.getAttribute('data-url'));
            const platform = this.getAttribute('data-platform');
            let shareUrl = '';

            switch(platform) {
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                    break;
                case 'twitter':
                    shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=Check%20this%20out%20on%20TeliHand`;
                    break;
                case 'whatsapp':
                    shareUrl = `https://wa.me/?text=Check%20this%20out%20on%20TeliHand:%20${url}`;
                    break;
                case 'telegram':
                    shareUrl = `https://t.me/share/url?url=${url}&text=Check%20this%20out%20on%20TeliHand`;
                    break;
            }

            if (shareUrl) {
                window.open(shareUrl, '_blank', 'width=600,height=400');
            }
        });
    });
});
</script>

@endsection