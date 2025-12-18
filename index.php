<?php
require_once 'config/config.php';
require_once 'includes/public-header.php';

// Redirect to dashboard if already logged in
if (isLoggedIn()) {
    redirect('dashboard.php');
}
?>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container text-center text-white position-relative" style="z-index: 2;">
            <div class="hero-content">
                <h1 class="display-2 fw-bold mb-4 animate-fade-in">Track Your Carbon Footprint</h1>
                <p class="lead mb-5 fs-4">Join thousands making a difference. Monitor, understand, and reduce your daily carbon emissions for a sustainable future.</p>
                <div class="hero-buttons">
                    <a href="auth/register.php" class="btn btn-success btn-lg px-5 py-3 me-3 shadow-lg">
                        <i class="bi bi-rocket-takeoff"></i> Get Started Free
                    </a>
                    <a href="#about" class="btn btn-outline-light btn-lg px-5 py-3 shadow-lg">
                        <i class="bi bi-info-circle"></i> Learn More
                    </a>
                </div>
                <div class="mt-5 pt-4">
                    <p class="small mb-2 opacity-75">Trusted by environmental advocates worldwide</p>
                    <div class="d-flex justify-content-center gap-4 flex-wrap">
                        <span class="badge bg-light text-dark px-3 py-2"><i class="bi bi-check-circle-fill text-success"></i> Free Forever</span>
                        <span class="badge bg-light text-dark px-3 py-2"><i class="bi bi-shield-check text-success"></i> Secure & Private</span>
                        <span class="badge bg-light text-dark px-3 py-2"><i class="bi bi-graph-up text-success"></i> Real-time Analytics</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <a href="#about" class="text-white text-decoration-none">
                <i class="bi bi-chevron-down fs-2 animate-bounce"></i>
            </a>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="py-5 bg-light">
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-5">
                        <span class="badge bg-success px-4 py-2 mb-3 fs-6 text-white">About Us</span>
                        <h2 class="display-4 fw-bold mb-4">Empowering Individuals to Fight Climate Change</h2>
                        <p class="lead mb-4 mx-auto" style="max-width: 800px; color: #4a5568;">CO2 Tracker is more than just a carbon calculator—it's a movement. We believe that individual actions, when combined, create powerful change.</p>
                        <p class="mb-5 mx-auto" style="max-width: 750px; color: #718096;">Founded by environmental scientists and tech innovators, our platform makes it easy for anyone to understand and reduce their carbon footprint. With real-time tracking, personalized insights, and community support, we're making sustainability accessible to everyone.</p>
                    </div>
                    
                    <div class="row g-4 mb-5">
                        <div class="col-md-6 col-lg-3">
                            <div class="text-center">
                                <div class="rounded-circle bg-success bg-opacity-10 p-4 d-inline-flex mb-3">
                                    <i class="bi bi-speedometer2 fs-1 text-success"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Real-time Tracking</h5>
                                <p class="text-muted small">Monitor daily emissions with instant feedback</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="text-center">
                                <div class="rounded-circle bg-success bg-opacity-10 p-4 d-inline-flex mb-3">
                                    <i class="bi bi-people fs-1 text-success"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Community Support</h5>
                                <p class="text-muted small">Connect with peers and expert coaches</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="text-center">
                                <div class="rounded-circle bg-success bg-opacity-10 p-4 d-inline-flex mb-3">
                                    <i class="bi bi-graph-up-arrow fs-1 text-success"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Smart Analytics</h5>
                                <p class="text-muted small">Visualize your impact with detailed insights</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="text-center">
                                <div class="rounded-circle bg-success bg-opacity-10 p-4 d-inline-flex mb-3">
                                    <i class="bi bi-book fs-1 text-success"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Education Hub</h5>
                                <p class="text-muted small">Learn sustainable practices and tips</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <a href="about.php" class="btn btn-success btn-lg px-5 py-3 shadow">
                            Read Our Story <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container my-5">
            <div class="text-center mb-5">
                <span class="badge bg-success-subtle text-success px-3 py-2 mb-3">Our Services</span>
                <h2 class="display-5 fw-bold mb-3">Everything You Need to Go Green</h2>
                <p class="lead text-muted">Comprehensive tools designed to make sustainable living simple and rewarding</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="service-card card h-100 border-0 shadow-lg">
                        <div class="card-body p-4">
                            <div class="service-icon mb-4">
                                <i class="bi bi-clipboard-data display-4 text-success"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Activity Tracking</h4>
                            <p class="text-muted mb-4">Log your daily activities including transportation, energy consumption, food choices, and waste. Our intelligent system automatically calculates your carbon emissions.</p>
                            <ul class="list-unstyled text-muted">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Real-time emission calculations</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Multiple activity categories</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Edit & delete activities</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Historical data access</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-card card h-100 border-0 shadow-lg">
                        <div class="card-body p-4">
                            <div class="service-icon mb-4">
                                <i class="bi bi-graph-up-arrow display-4 text-success"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Smart Analytics</h4>
                            <p class="text-muted mb-4">Visualize your carbon footprint with interactive charts and comprehensive analytics. Track trends, set goals, and measure your environmental impact over time.</p>
                            <ul class="list-unstyled text-muted">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Interactive charts & graphs</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Category breakdowns</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Progress tracking</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Goal setting & monitoring</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-card card h-100 border-0 shadow-lg">
                        <div class="card-body p-4">
                            <div class="service-icon mb-4">
                                <i class="bi bi-lightbulb display-4 text-success"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Personalized Tips</h4>
                            <p class="text-muted mb-4">Receive customized eco-friendly recommendations based on your emission patterns. Learn practical ways to reduce your carbon footprint in daily life.</p>
                            <ul class="list-unstyled text-muted">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>AI-powered suggestions</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Educational content library</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Category-specific tips</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Expert resources</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-card card h-100 border-0 shadow-lg">
                        <div class="card-body p-4">
                            <div class="service-icon mb-4">
                                <i class="bi bi-people-fill display-4 text-success"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Peer Coaching</h4>
                            <p class="text-muted mb-4">Connect with certified peer coaches who provide motivation, accountability, and personalized guidance on your sustainability journey.</p>
                            <ul class="list-unstyled text-muted">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>One-on-one coaching</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Regular check-ins</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Motivational messages</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Lifestyle recommendations</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-card card h-100 border-0 shadow-lg">
                        <div class="card-body p-4">
                            <div class="service-icon mb-4">
                                <i class="bi bi-mortarboard display-4 text-success"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Education Hub</h4>
                            <p class="text-muted mb-4">Access curated educational content from environmental officers. Learn about climate science, sustainable practices, and environmental policy.</p>
                            <ul class="list-unstyled text-muted">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Expert-curated content</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Multiple categories</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Regular updates</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Science-backed information</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-card card h-100 border-0 shadow-lg">
                        <div class="card-body p-4">
                            <div class="service-icon mb-4">
                                <i class="bi bi-shield-check display-4 text-success"></i>
                            </div>
                            <h4 class="fw-bold mb-4">Secure & Private</h4>
                            <p class="text-muted mb-4">Your data is protected with industry-standard security. We never share your personal information without consent.</p>
                            <ul class="list-unstyled text-muted">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Encrypted connections</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Privacy-first approach</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Secure authentication</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Data ownership rights</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="services.php" class="btn btn-success btn-lg px-5">View All Services <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section id="mission-vision" class="py-5 mission-vision-section">
        <div class="container my-5">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="mission-card p-5 rounded-4 h-100">
                        <div class="icon-wrapper mb-4">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h2 class="display-6 fw-bold mb-4" style="color: #000000;">Our Mission</h2>
                        <p class="fs-5 mb-4" style="color: #000000;">To empower individuals worldwide with the knowledge and tools needed to understand, monitor, and reduce their carbon footprint, making sustainable living accessible and achievable for everyone.</p>
                        <p style="color: #000000; opacity: 0.85;">We believe that every person has the power to make a difference. By providing real-time tracking, personalized insights, and community support, we're democratizing climate action and making it easy for anyone to contribute to a healthier planet.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="vision-card p-5 rounded-4 h-100">
                        <div class="icon-wrapper mb-4">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h2 class="display-6 fw-bold mb-4" style="color: #000000;">Our Vision</h2>
                        <p class="fs-5 mb-4" style="color: #000000;">A world where every individual actively participates in climate solutions, creating a collective impact that ensures a sustainable future for generations to come.</p>
                        <p style="color: #000000; opacity: 0.85;">We envision a global community of conscious citizens who understand their environmental impact and take daily actions to protect our planet. Through technology, education, and collaboration, we're building the foundation for a carbon-neutral future.</p>
                    </div>
                </div>
            </div>

            <div class="row mt-5 text-center g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-box-white">
                        <h2 class="display-4 fw-bold mb-2 text-emerald-600">5,000+</h2>
                        <p class="mb-0 text-gray-700">Active Users</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box-white">
                        <h2 class="display-4 fw-bold mb-2 text-emerald-600">50K+</h2>
                        <p class="mb-0 text-gray-700">Activities Logged</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box-white">
                        <h2 class="display-4 fw-bold mb-2 text-emerald-600">2M+</h2>
                        <p class="mb-0 text-gray-700">Tons CO₂ Tracked</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box-white">
                        <h2 class="display-4 fw-bold mb-2 text-emerald-600">100+</h2>
                        <p class="mb-0 text-gray-700">Peer Coaches</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5">
        <div class="container my-5">
            <div class="card border-0 shadow-xl overflow-hidden">
                <div class="card-body p-5 text-center bg-gradient-cta">
                    <div class="cta-content">
                        <h2 class="display-4 fw-bold mb-4" style="color: #000000;">Ready to Make a Difference?</h2>
                        <p class="lead mb-5" style="color: #000000; opacity: 0.85;">Join thousands of users tracking their carbon footprint and creating positive environmental impact.</p>
                        <div class="d-flex gap-3 justify-content-center flex-wrap">
                            <a href="auth/register.php" class="btn btn-dark btn-lg px-5 py-3 shadow-lg fw-bold">
                                <i class="bi bi-rocket-takeoff"></i> Start Tracking Now
                            </a>
                            <a href="#about" class="btn btn-outline-dark btn-lg px-5 py-3 fw-bold">
                                <i class="bi bi-info-circle"></i> Learn More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
