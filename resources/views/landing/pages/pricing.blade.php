@extends('landing.layouts.master')
@section('title', 'Pricing')

@section('content')


<section class="py-5 bg-primary text-light text-center">
    <div class="container">
        <h1 class="fw-bold mb-3">Select a TeliHand Plan Suitable for You</h1>
        <p class="mb-4">Enjoy original video quality playback, uploading files up to 128 GB, and 22+ benefits.</p>
    </div>
</section>

<!-- Pricing Cards -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 justify-content-center">

            <!-- Free Plan -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm text-center">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Free</h5>
                        <p class="card-text">Basic version with 1024 GB cloud storage</p>
                        <ul class="list-unstyled mb-4 text-start">
                            <li>✔ 1024 GB Storage</li>
                            <li>✔ Original-quality video playback</li>
                            <li>✔ Cloud decompression</li>
                            <li>✔ Free of advertising</li>
                            <li>✔ Encrypted space</li>
                        </ul>
                        <span class="h4 fw-bold">$0 / month</span>
                        <a href="#" class="btn btn-outline-primary mt-3 w-100">Select Free</a>
                    </div>
                </div>
            </div>

            <!-- Premium Plan -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm text-center border-primary">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Premium</h5>
                        <p class="card-text">Lowest price with 2048 GB storage</p>
                        <ul class="list-unstyled mb-4 text-start">
                            <li>✔ 2048 GB Storage</li>
                            <li>✔ Original-quality video playback</li>
                            <li>✔ Cloud decompression</li>
                            <li>✔ Upload files up to 128 GB</li>
                            <li>✔ Encrypted space</li>
                        </ul>
                        <div class="mb-3">
                            <span class="h4 fw-bold">$3.49 / month</span><br>
                            <small class="text-muted">Automatically renews at $3.49 per month</small>
                        </div>
                        <a href="#" class="btn btn-primary w-100 mb-2">Purchase Monthly</a>
                        <a href="#" class="btn btn-outline-primary w-100">Purchase Yearly (50% OFF)</a>
                    </div>
                </div>
            </div>

            <!-- Premium+ Plan -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm text-center">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Premium+</h5>
                        <p class="card-text">Advanced features and 2048 GB storage</p>
                        <ul class="list-unstyled mb-4 text-start">
                            <li>✔ 2048 GB Storage</li>
                            <li>✔ Upload files up to 128 GB</li>
                            <li>✔ Ultra-fast backup & download</li>
                            <li>✔ Automatic video backup</li>
                            <li>✔ App access & multi-device</li>
                        </ul>
                        <div class="mb-3">
                            <span class="h4 fw-bold">$3.89 / month</span><br>
                            <small class="text-muted">Automatic renewal at the same rate</small>
                        </div>
                        <a href="#" class="btn btn-primary w-100 mb-2">Purchase Monthly</a>
                        <a href="#" class="btn btn-outline-primary w-100">Purchase Yearly</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Redemption Code -->
        <div class="text-center mt-5">
            <input type="text" class="form-control w-50 d-inline-block" placeholder="Got a redemption code?">
            <button class="btn btn-primary ms-2">Redeem</button>
        </div>
    </div>
</section>

<!-- Benefit Highlights -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h3 class="fw-bold mb-4">TeliHand Benefit Scenarios</h3>
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card p-4 h-100 shadow-sm">
                    <h5 class="fw-bold">Storage & Transmission</h5>
                    <p>2TB large space and original video backup</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 h-100 shadow-sm">
                    <h5 class="fw-bold">Media Playback</h5>
                    <p>HD Quality and Accelerated Experience</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 h-100 shadow-sm">
                    <h5 class="fw-bold">Compare All Features</h5>
                    <p>41+ features available in Premium & Premium+</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Feature Comparison Table -->
<section class="py-5">
    <div class="container">
        <h3 class="fw-bold text-center mb-4">Plan Comparison & Functions</h3>
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Feature</th>
                        <th>Free</th>
                        <th>Premium</th>
                        <th>Premium+</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Cloud Storage</td>
                        <td>1024 GB</td>
                        <td>2048 GB</td>
                        <td>2048 GB</td>
                    </tr>
                    <tr>
                        <td>Max File Upload</td>
                        <td>4 GB</td>
                        <td>128 GB</td>
                        <td>128 GB</td>
                    </tr>
                    <tr>
                        <td>Video Playback Quality</td>
                        <td>480P</td>
                        <td>4K</td>
                        <td>4K Ultra</td>
                    </tr>
                    <tr>
                        <td>File Restore</td>
                        <td>1 file / 10 days</td>
                        <td>5 files / 30 days</td>
                        <td>5 files / 30 days</td>
                    </tr>
                    <tr>
                        <td>Ultra-fast Upload</td>
                        <td>—</td>
                        <td>App</td>
                        <td>App</td>
                    </tr>
                    <tr>
                        <td>Automatic Video Backup</td>
                        <td>—</td>
                        <td>Yes</td>
                        <td>Yes</td>
                    </tr>
                    <tr>
                        <td>Ad-free</td>
                        <td>—</td>
                        <td>✔</td>
                        <td>✔</td>
                    </tr>
                    <tr>
                        <td>AI Privileges</td>
                        <td>—</td>
                        <td>—</td>
                        <td>✔</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Competitor Comparison -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h3 class="fw-bold mb-4">TeliHand Advantages</h3>
        <div class="row g-4 justify-content-center">

            <div class="col-md-4">
                <div class="card shadow-sm p-4 h-100">
                    <h5 class="fw-bold">TeliHand</h5>
                    <p>$3.49 / month</p>
                    <p>2048GB per month</p>
                    <p>Free 1024GB storage</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-4 h-100">
                    <h5 class="fw-bold">OneDrive</h5>
                    <p>$6.99 / month</p>
                    <p>1000GB per month</p>
                    <p>Free 5GB storage</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-4 h-100">
                    <h5 class="fw-bold">Google Drive</h5>
                    <p>$12 / month</p>
                    <p>2000GB per month</p>
                    <p>Free 5GB storage</p>
                </div>
            </div>

        </div>
    </div>
</section>



@endsection
