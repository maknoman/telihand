@extends('landing.layouts.master')
@section('title', 'Help & Feedback')

@section('content')

    <section class="py-5 bg-light">
    <div class="container">
        <h1 class="fw-bold text-center mb-4">TeliHand Premium Help & Feedback</h1>

        <!-- Categories -->
        <div class="mb-4 text-center">
            <span class="badge bg-primary mx-1">Store and Organize</span>
            <span class="badge bg-primary mx-1">Transfer and Share</span>
            <span class="badge bg-primary mx-1">Automatic Backup</span>
            <span class="badge bg-primary mx-1">Benefits</span>
            <span class="badge bg-primary mx-1">Webmaster Center</span>
            <span class="badge bg-primary mx-1">Account</span>
            <span class="badge bg-primary mx-1">Other</span>
            <span class="badge bg-primary mx-1">Give Advice</span>
            <span class="badge bg-primary mx-1">Common Questions</span>
            <span class="badge bg-primary mx-1">Help & Feedback</span>
        </div>

        <!-- FAQ Accordion -->
        <div class="accordion" id="helpAccordion">

            <!-- Premium Benefits -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                        What are the Premium benefits?
                    </button>
                </h2>
                <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        Premium offers large storage space, faster transfer speeds, automatic backup, and priority support.
                    </div>
                </div>
            </div>

            <!-- Purchase Membership -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                        How to purchase membership?
                    </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        You can purchase Premium via the app or website using your preferred payment method.
                    </div>
                </div>
            </div>

            <!-- Membership Not Activated -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                        Membership not activated after purchase
                    </button>
                </h2>
                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        If your membership is not activated, please check your payment status and contact support.
                    </div>
                </div>
            </div>

            <!-- Premium Expiration -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                        Impact of Premium expiration
                    </button>
                </h2>
                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        After expiration, Premium features will be disabled. Your files remain safe in storage.
                    </div>
                </div>
            </div>

            <!-- Cancel Membership -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                        How to cancel membership
                    </button>
                </h2>
                <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        You can cancel Premium via the account settings in the app or website.
                    </div>
                </div>
            </div>

            <!-- Store and Organize -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                        How to store files?
                    </button>
                </h2>
                <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="heading6" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        You can upload files via the web or app interface. Files are stored securely in your TeliHand cloud storage.
                    </div>
                </div>
            </div>

            <!-- Create a folder -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading7">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                        How to create a folder?
                    </button>
                </h2>
                <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="heading7" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        Click “New Folder” in your storage dashboard, enter a name, and save to create a folder.
                    </div>
                </div>
            </div>

            <!-- File Lost / Recovery -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading8">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                        File lost / recovery
                    </button>
                </h2>
                <div id="collapse8" class="accordion-collapse collapse" aria-labelledby="heading8" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        Check the Recycle Bin for deleted files. Contact support if files cannot be recovered.
                    </div>
                </div>
            </div>

            <!-- Upload / Download Issues -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading9">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                        Upload / download failed
                    </button>
                </h2>
                <div id="collapse9" class="accordion-collapse collapse" aria-labelledby="heading9" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        Please check:
                        <ul>
                            <li>Network connection</li>
                            <li>File existence</li>
                            <li>Permissions / authorized albums</li>
                            <li>Sufficient storage space</li>
                            <li>Cloud files not deleted</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Other Common Issues -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading10">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                        Upload/download speed slow
                    </button>
                </h2>
                <div id="collapse10" class="accordion-collapse collapse" aria-labelledby="heading10" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        Large files or network instability may slow down transfers. Use a stable connection.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="heading11">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapse11">
                        Limit of file upload size
                    </button>
                </h2>
                <div id="collapse11" class="accordion-collapse collapse" aria-labelledby="heading11" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        The maximum file size is determined by your Premium plan. Upgrade for higher limits.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="heading12">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse12" aria-expanded="false" aria-controls="collapse12">
                        How to cancel sharing?
                    </button>
                </h2>
                <div id="collapse12" class="accordion-collapse collapse" aria-labelledby="heading12" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        Navigate to the shared file and select “Stop Sharing” to cancel sharing.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="heading13">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse13" aria-expanded="false" aria-controls="collapse13">
                        How to turn on/off automatic backup?
                    </button>
                </h2>
                <div id="collapse13" class="accordion-collapse collapse" aria-labelledby="heading13" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        Enable or disable backup in the settings menu. Choose which folders or media types to backup automatically.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="heading14">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse14" aria-expanded="false" aria-controls="collapse14">
                        Where are the backuped photos/videos?
                    </button>
                </h2>
                <div id="collapse14" class="accordion-collapse collapse" aria-labelledby="heading14" data-bs-parent="#helpAccordion">
                    <div class="accordion-body">
                        Backed-up photos/videos are stored in your Premium cloud account and accessible via the app or website.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


@endsection
