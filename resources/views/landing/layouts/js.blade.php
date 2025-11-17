<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Animation Library -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<script>
    // Loader with smooth fade
    window.addEventListener('load', function() {
        setTimeout(function() { 
            var loader = document.getElementById('loader');
            loader.style.opacity = '0';
            document.body.classList.add('loaded');
            setTimeout(function() {
                loader.style.display = 'none';
            }, 1000); 
        }, 500); // reduced delay for faster loader visibility
    });

    // Sticky navbar & go to top button
    window.addEventListener('scroll', function() {
        var navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('sticky');
        } else {
            navbar.classList.remove('sticky');
        }

        var goTopBtn = document.getElementById('goTopBtn');
        if (window.scrollY > 300) {
            goTopBtn.style.display = 'block';
        } else {
            goTopBtn.style.display = 'none';
        }
    });

    // Go to top smooth scroll
    document.getElementById('goTopBtn').addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>
