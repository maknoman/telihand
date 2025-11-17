@extends('landing.layouts.master')
@section('title', 'Home')

@section('content')

    {{-- Hero Section START --}}
    <section class="hero d-flex align-items-center">
        <div class="overlay"></div>
        <div class="container position-relative z-2">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0 hero-text">
            <h1 class="display-4 fw-bold text-white hero-title animate__animated animate__fadeInUp">
                Secure 1500GB+ Cloud Storage
            </h1>
            <p class="lead text-white hero-subtitle animate__animated animate__fadeInUp animate__delay-1s">
                Store, share, and access your files anytime, anywhere with <strong>TeliHand</strong> – the simplest cloud solution.
            </p>
            <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                <a href="#" class="btn btn-light btn-lg shadow-lg hero-btn animate__animated animate__fadeInUp animate__delay-2s">Get Started</a>
                <a href="#" class="btn btn-outline-light btn-lg hero-btn animate__animated animate__fadeInUp animate__delay-2s">Download</a>
            </div>
            </div>
            <div class="col-lg-6 text-center hero-img-container">
            <img src="https://img.icons8.com/clouds/500/cloud.png" class="img-fluid hero-img floating" alt="Cloud">
            </div>
        </div>
        </div>
    </section>
    {{-- Hero Section END --}}


    <!-- Backup and Share Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-3">Backup and Share</h2>
                    <p>Easily back up or share your cloud files through our desktop apps, mobile apps, or the web. If you sync or back up data from any device, all changes will be automatically updated in real time, so you can access the latest files anytime, anywhere on all devices.</p>
                    <a href="#" class="btn btn-primary mt-3">Get Started</a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('landing/images/backup_share.png') }}" class="img-fluid" alt="Backup & Share">
                </div>
            </div>
        </div>
    </section>

    <!-- Security Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('landing/images/safeImg.png') }}" class="img-fluid" alt="Data Security">
                </div>
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-3">TeliHand Protects Your Data Security</h2>
                    <p>TeliHand highly values your data security and privacy protection, and safeguards your cloud data through its industry-leading storage capacity and technology certification.</p>
                    <a href="#" class="btn btn-outline-primary mt-3">More about security <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Premium Privileges Section -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Privileges for Premium Users</h2>
            <div class="d-flex flex-wrap justify-content-center gap-3">

                <!-- Each card width is 18% to fit 5 per row -->
                <div class="card text-center p-2 shadow-sm" style="width:18%;">
                    <img src="{{ asset('landing/images/premium_icons/2tb_storage.png') }}" alt="2TB Storage" style="width:50px; height:50px;" class="mb-2">
                    <h6 class="small">2TB Large Cloud Storage</h6>
                </div>

                <div class="card text-center p-2 shadow-sm" style="width:18%;">
                    <img src="{{ asset('landing/images/premium_icons/video_audio_speed.png') }}" alt="Multi-speed Playback" style="width:50px; height:50px;" class="mb-2">
                    <h6 class="small">Play Video & Audio with Multi-speed</h6>
                </div>

                <div class="card text-center p-2 shadow-sm" style="width:18%;">
                    <img src="{{ asset('landing/images/premium_icons/hd_video.png') }}" alt="HD Video" style="width:50px; height:50px;" class="mb-2">
                    <h6 class="small">Choose Video Clarity (HD 1080P)</h6>
                </div>

                <div class="card text-center p-2 shadow-sm" style="width:18%;">
                    <img src="{{ asset('landing/images/premium_icons/auto_backup.png') }}" alt="Auto Backup" style="width:50px; height:50px;" class="mb-2">
                    <h6 class="small">Auto Backup Video & Folder</h6>
                </div>

                <div class="card text-center p-2 shadow-sm" style="width:18%;">
                    <img src="{{ asset('landing/images/premium_icons/decompression.png') }}" alt="Online Decompression" style="width:50px; height:50px;" class="mb-2">
                    <h6 class="small">Online Decompression</h6>
                </div>

                <div class="card text-center p-2 shadow-sm" style="width:18%;">
                    <img src="{{ asset('landing/images/premium_icons/batch_download.png') }}" alt="Batch Download" style="width:50px; height:50px;" class="mb-2">
                    <h6 class="small">Download Files in Batch, High-Speed</h6>
                </div>

                <div class="card text-center p-2 shadow-sm" style="width:18%;">
                    <img src="{{ asset('landing/images/premium_icons/locked_box.png') }}" alt="Locked Box" style="width:50px; height:50px;" class="mb-2">
                    <h6 class="small">Locked Box for Private Storage</h6>
                </div>

                <div class="card text-center p-2 shadow-sm" style="width:18%;">
                    <img src="{{ asset('landing/images/premium_icons/no_ads.png') }}" alt="No Ads" style="width:50px; height:50px;" class="mb-2">
                    <h6 class="small">No Ads</h6>
                </div>

                <div class="card text-center p-2 shadow-sm" style="width:18%;">
                    <img src="{{ asset('landing/images/premium_icons/recycle_bin.png') }}" alt="Recycle Bin" style="width:50px; height:50px;" class="mb-2">
                    <h6 class="small">Recycle Bin 30 Days</h6>
                </div>

                <div class="card text-center p-2 shadow-sm" style="width:18%;">
                    <img src="{{ asset('landing/images/premium_icons/large_backup.png') }}" alt="Backup Large Files" style="width:50px; height:50px;" class="mb-2">
                    <h6 class="small">Backup Large Files</h6>
                </div>

            </div>
        </div>
    </section>


    <!-- Pricing Plans Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Pricing Plans</h2>
                <p class="text-muted">Choose the plan that fits your needs.</p>
            </div>

            <div class="row g-4 justify-content-center">

                <!-- Basic Plan -->
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center p-4">
                            <h5 class="card-title fw-bold">Basic</h5>
                            <h6 class="card-price my-3">$10<span class="text-muted fs-6">/mo</span></h6>
                            <p class="text-muted">Perfect for personal projects</p>
                            <ul class="list-unstyled mt-3 mb-4">
                                <li class="mb-2">✔ 5 Projects</li>
                                <li class="mb-2">✔ 10 GB Storage</li>
                                <li class="mb-2">✔ Basic Support</li>
                            </ul>
                            <a href="#" class="btn btn-outline-primary btn-lg w-100">Choose Plan</a>
                        </div>
                    </div>
                </div>

                <!-- Standard Plan -->
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100 border-primary">
                        <div class="card-body text-center p-4">
                            <h5 class="card-title fw-bold">Standard</h5>
                            <h6 class="card-price my-3">$29<span class="text-muted fs-6">/mo</span></h6>
                            <p class="text-muted">Ideal for small teams</p>
                            <ul class="list-unstyled mt-3 mb-4">
                                <li class="mb-2">✔ 20 Projects</li>
                                <li class="mb-2">✔ 50 GB Storage</li>
                                <li class="mb-2">✔ Priority Support</li>
                            </ul>
                            <a href="#" class="btn btn-primary btn-lg w-100">Choose Plan</a>
                        </div>
                    </div>
                </div>

                <!-- Premium Plan -->
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center p-4">
                            <h5 class="card-title fw-bold">Premium</h5>
                            <h6 class="card-price my-3">$59<span class="text-muted fs-6">/mo</span></h6>
                            <p class="text-muted">Best for large teams</p>
                            <ul class="list-unstyled mt-3 mb-4">
                                <li class="mb-2">✔ Unlimited Projects</li>
                                <li class="mb-2">✔ 200 GB Storage</li>
                                <li class="mb-2">✔ 24/7 Support</li>
                            </ul>
                            <a href="#" class="btn btn-outline-primary btn-lg w-100">Choose Plan</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Referral Program Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="fw-bold text-center mb-4">Make Money with Referral Program</h2>
            <p class="text-center mb-5">You can easily earn over $100 a week on any plan you choose!</p>

            <div class="row g-4 justify-content-center">

                <!-- New Users -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm text-center p-3">
                        <img src="{{ asset('landing/images/referral/new_users.png') }}" alt="New Users" class="mb-3" style="width:60px; height:60px;">
                        <h5 class="fw-bold">New Users</h5>
                        <p>Earn money by bringing in new users through sharing file links. For every new user, you can earn up to $0.50.</p>
                    </div>
                </div>

                <!-- Video Play -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm text-center p-3">
                        <img src="{{ asset('landing/images/referral/video_play.png') }}" alt="Video Play" class="mb-3" style="width:60px; height:60px;">
                        <h5 class="fw-bold">Video Play</h5>
                        <p>Earn money based on the number of plays for shared video content. For every 1000 plays, you can earn up to $2.9.</p>
                    </div>
                </div>

                <!-- Earn from Ads and Premium -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm text-center p-3">
                        <img src="{{ asset('landing/images/referral/ads_premium.png') }}" alt="Ads & Premium" class="mb-3" style="width:60px; height:60px;">
                        <h5 class="fw-bold">Ads & Premium</h5>
                        <p>Earn significant bonuses through ad displays and facilitating user Premium purchases. You will gain 50% of the Premium fee paid by users through your shared links.</p>
                    </div>
                </div>

                <!-- Paid Content -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm text-center p-3">
                        <img src="{{ asset('landing/images/referral/paid_content.png') }}" alt="Paid Content" class="mb-3" style="width:60px; height:60px;">
                        <h5 class="fw-bold">Paid Content</h5>
                        <p>Set flexible prices for content and earn money through user purchases. Set prices up to $100 per item.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="fw-bold text-center mb-5">Testimonials</h2>

            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">

                    <!-- Testimonial 1 -->
                    <div class="carousel-item active">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="{{ asset('landing/images/testimonials/user1.jpg') }}" class="rounded-circle mb-3" alt="Aman" style="width:80px; height:80px;">
                            <p class="fst-italic">"I earned $400 in the first week using TeliHand referral program! It’s easy and efficient. Highly recommended!"</p>
                            <h6 class="fw-bold">Aman</h6>
                            <small>Webmaster & Content Creator</small>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="carousel-item">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="{{ asset('landing/images/testimonials/user2.jpg') }}" class="rounded-circle mb-3" alt="Rechard" style="width:80px; height:80px;">
                            <p class="fst-italic">"I earned nearly $500 in just 5 days! TeliHand makes it easy to monetize your content." </p>
                            <h6 class="fw-bold">Rechard</h6>
                            <small>Blogger & Referrer</small>
                        </div>
                    </div>

                    <!-- Add more testimonials here -->

                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>

            </div>
        </div>
    </section>


@endsection
