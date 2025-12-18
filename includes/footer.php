    </main>

    <!-- Footer -->
    <footer class="footer-modern bg-dark text-white pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row g-4 pb-4">
                <!-- About Column -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="fw-bold mb-4 d-flex align-items-center">
                        <span class="fs-3 me-2">🌱</span>
                        <span class="text-gradient-footer"><?php echo SITE_NAME; ?></span>
                    </h5>
                    <p class="footer-text mb-4">Empowering individuals to track, understand, and reduce their carbon footprint for a sustainable future.</p>
                    <div class="social-links d-flex gap-3">
                        <a href="#" class="social-link" title="Facebook" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="social-link" title="Twitter" aria-label="Twitter">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="social-link" title="Instagram" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="social-link" title="LinkedIn" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-4 footer-heading">Quick Links</h5>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/index.php" class="footer-link">
                                <i class="bi bi-chevron-right me-1"></i> Home
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/pages/about.php" class="footer-link">
                                <i class="bi bi-chevron-right me-1"></i> About Us
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/pages/services.php" class="footer-link">
                                <i class="bi bi-chevron-right me-1"></i> Services
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="footer-link">
                                <i class="bi bi-chevron-right me-1"></i> Contact
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Resources -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-4 footer-heading">Resources</h5>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/auth/register.php" class="footer-link">
                                <i class="bi bi-chevron-right me-1"></i> Get Started
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/auth/login.php" class="footer-link">
                                <i class="bi bi-chevron-right me-1"></i> Login
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/pages/privacy-policy.php" class="footer-link">
                                <i class="bi bi-chevron-right me-1"></i> Privacy Policy
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/pages/terms-of-service.php" class="footer-link">
                                <i class="bi bi-chevron-right me-1"></i> Terms of Service
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-4 footer-heading">Contact Info</h5>
                    <ul class="list-unstyled footer-contact">
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi bi-geo-alt-fill text-emerald me-3 mt-1 fs-5"></i>
                            <span class="footer-text">10 Watfa Street<br>Port Loko City</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi bi-envelope-fill text-emerald me-3 mt-1 fs-5"></i>
                            <a href="mailto:info@co2tracker.com" class="footer-link">info@co2tracker.com</a>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi bi-phone-fill text-emerald me-3 mt-1 fs-5"></i>
                            <a href="tel:+233538426353" class="footer-link">+233 538426353</a>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="footer-divider my-4">

            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 footer-copyright">
                        &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 footer-love">
                        Made with ❤️ for the Planet
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top" aria-label="Back to top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script>
        // Back to Top Button - Enhanced
        const backToTopButton = document.getElementById('backToTop');
        
        if (backToTopButton) {
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopButton.style.display = 'flex';
                    backToTopButton.classList.add('show');
                } else {
                    backToTopButton.style.display = 'none';
                    backToTopButton.classList.remove('show');
                }
            });
            
            backToTopButton.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }

        // Smooth Scrolling for Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href !== '') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        const navHeight = document.querySelector('.navbar') ? document.querySelector('.navbar').offsetHeight : 0;
                        const targetPosition = target.offsetTop - navHeight;
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });

        // Active Navigation on Scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');

        function setActiveNav() {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                const sectionHeight = section.clientHeight;
                if (window.pageYOffset >= sectionTop) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').includes('#' + current)) {
                    link.classList.add('active');
                }
            });
        }

        window.addEventListener('scroll', setActiveNav);
        
        // Add scroll reveal animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.service-card, .team-card, .stat-box').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>
