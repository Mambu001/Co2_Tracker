<?php
require_once '../config/config.php';
require_once '../includes/public-header.php';

$pageTitle = "Our Services";
?>

<section class="page-header text-white py-5" style="background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);">
    <div class="container py-5 mt-5">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-3 fw-bold mb-3">Our Services</h1>
                <p class="lead fs-4">Comprehensive tools to track, understand, and reduce your carbon footprint.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container my-5">
        <div class="row g-5">
            <!-- Activity Tracking -->
            <div class="col-12">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="service-icon-large mb-4">
                            <i class="bi bi-clipboard-data display-1 text-success"></i>
                        </div>
                        <h2 class="display-6 fw-bold mb-4">Activity Tracking</h2>
                        <p class="lead text-muted mb-4">Track every aspect of your daily carbon emissions with our comprehensive logging system.</p>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <div>
                                    <strong>Transportation:</strong> Log car, bus, train, bicycle, and walking activities with automatic emission calculations
                                </div>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <div>
                                    <strong>Energy Usage:</strong> Track electricity and heating consumption in your home
                                </div>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <div>
                                    <strong>Food Choices:</strong> Monitor dietary impact including meat, dairy, and plant-based meals
                                </div>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <div>
                                    <strong>Waste Management:</strong> Track recycling and waste disposal activities
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-xl">
                            <div class="card-body p-5 bg-white rounded-4">
                                <h5 class="fw-bold mb-4">Key Features</h5>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center p-3 bg-white rounded-3 shadow-sm">
                                            <i class="bi bi-lightning-fill text-warning fs-4 me-3"></i>
                                            <div>
                                                <div class="fw-bold small">Instant</div>
                                                <div class="small text-muted">Calculations</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center p-3 bg-white rounded-3 shadow-sm">
                                            <i class="bi bi-pencil-square text-primary fs-4 me-3"></i>
                                            <div>
                                                <div class="fw-bold small">Easy</div>
                                                <div class="small text-muted">Editing</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center p-3 bg-white rounded-3 shadow-sm">
                                            <i class="bi bi-clock-history text-info fs-4 me-3"></i>
                                            <div>
                                                <div class="fw-bold small">Complete</div>
                                                <div class="small text-muted">History</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center p-3 bg-white rounded-3 shadow-sm">
                                            <i class="bi bi-phone text-success fs-4 me-3"></i>
                                            <div>
                                                <div class="fw-bold small">Mobile</div>
                                                <div class="small text-muted">Friendly</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <hr class="my-5">
            </div>

            <!-- Analytics & Insights -->
            <div class="col-12">
                <div class="row align-items-center flex-row-reverse">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="service-icon-large mb-4">
                            <i class="bi bi-graph-up-arrow display-1 text-success"></i>
                        </div>
                        <h2 class="display-6 fw-bold mb-4">Smart Analytics</h2>
                        <p class="lead text-muted mb-4">Visualize your environmental impact with powerful analytics and insights.</p>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <div>
                                    <strong>Interactive Charts:</strong> Beautiful visualizations powered by Chart.js showing trends over time
                                </div>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <div>
                                    <strong>Category Breakdown:</strong> See which areas contribute most to your carbon footprint
                                </div>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <div>
                                    <strong>Progress Tracking:</strong> Monitor your improvement with comparison tools
                                </div>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <div>
                                    <strong>Personalized Insights:</strong> Get AI-powered recommendations based on your patterns
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <div class="card border-success border-2 shadow-xl">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0 fw-bold">Sample Analytics Dashboard</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3 text-center">
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded-3">
                                            <h3 class="display-6 text-success mb-0">245</h3>
                                            <small class="text-muted">kg CO₂/month</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded-3">
                                            <h3 class="display-6 text-success mb-0">-15%</h3>
                                            <small class="text-muted">vs last month</small>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-3 bg-light rounded-3">
                                            <div class="d-flex justify-content-between mb-2">
                                                <small>Transport</small>
                                                <small class="fw-bold">45%</small>
                                            </div>
                                            <div class="progress mb-3" style="height: 10px;">
                                                <div class="progress-bar" style="width: 45%"></div>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <small>Energy</small>
                                                <small class="fw-bold">30%</small>
                                            </div>
                                            <div class="progress mb-3" style="height: 10px;">
                                                <div class="progress-bar" style="width: 30%"></div>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <small>Food</small>
                                                <small class="fw-bold">25%</small>
                                            </div>
                                            <div class="progress" style="height: 10px;">
                                                <div class="progress-bar" style="width: 25%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <hr class="my-5">
            </div>

            <!-- More Services Grid -->
            <div class="col-12">
                <h2 class="display-6 fw-bold text-center mb-5">Additional Services</h2>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-lg">
                            <div class="card-body p-4">
                                <i class="bi bi-people-fill display-4 text-success mb-3"></i>
                                <h4 class="fw-bold mb-3">Peer Coaching</h4>
                                <p class="text-muted mb-4">Get paired with certified peer coaches who provide personalized support, motivation, and accountability throughout your sustainability journey.</p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2">✓ One-on-one guidance</li>
                                    <li class="mb-2">✓ Regular progress check-ins</li>
                                    <li class="mb-2">✓ Motivational messages</li>
                                    <li>✓ Lifestyle change recommendations</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-lg">
                            <div class="card-body p-4">
                                <i class="bi bi-mortarboard display-4 text-success mb-3"></i>
                                <h4 class="fw-bold mb-3">Education Hub</h4>
                                <p class="text-muted mb-4">Access a comprehensive library of educational content curated by environmental officers covering climate science, sustainability, and eco-friendly practices.</p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2">✓ Expert-written articles</li>
                                    <li class="mb-2">✓ Multiple categories (Energy, Transport, Food, Waste)</li>
                                    <li class="mb-2">✓ Regular content updates</li>
                                    <li>✓ Science-backed information</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-lg">
                            <div class="card-body p-4">
                                <i class="bi bi-chat-dots display-4 text-success mb-3"></i>
                                <h4 class="fw-bold mb-3">Community Support</h4>
                                <p class="text-muted mb-4">Join a vibrant community of environmentally conscious individuals. Share experiences, learn from others, and stay motivated together.</p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2">✓ Direct messaging with coaches</li>
                                    <li class="mb-2">✓ Community forums</li>
                                    <li class="mb-2">✓ Success stories</li>
                                    <li>✓ Peer support network</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-lg">
                            <div class="card-body p-4">
                                <i class="bi bi-shield-check display-4 text-success mb-3"></i>
                                <h4 class="fw-bold mb-3">Role Advancement</h4>
                                <p class="text-muted mb-4">Grow within our community! Users can request to become peer coaches or environmental officers to help others on their sustainability journey.</p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2">✓ Easy role upgrade requests</li>
                                    <li class="mb-2">✓ Admin review process</li>
                                    <li class="mb-2">✓ Training and resources</li>
                                    <li>✓ Make a bigger impact</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container my-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Choose Your Path</h2>
            <p class="lead text-muted">Different roles for different levels of engagement</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-2 border-primary">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h5 class="mb-0 fw-bold">Regular User</h5>
                        <p class="small mb-0 opacity-75">Start Your Journey</p>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Activity logging</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Analytics dashboard</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Progress tracking</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Educational content</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Peer coach support</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-2 border-success">
                    <div class="card-header bg-success text-white text-center py-3">
                        <h5 class="mb-0 fw-bold">Peer Coach</h5>
                        <p class="small mb-0 opacity-75">Help Others Succeed</p>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>All user features</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>View assigned users</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Send messages</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Track user progress</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Provide recommendations</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-2 border-info">
                    <div class="card-header bg-info text-white text-center py-3">
                        <h5 class="mb-0 fw-bold">Environmental Officer</h5>
                        <p class="small mb-0 opacity-75">Share Knowledge</p>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>All user features</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Create educational content</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Manage content library</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Curate resources</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Community leadership</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-2 border-warning">
                    <div class="card-header bg-warning text-dark text-center py-3">
                        <h5 class="mb-0 fw-bold">Administrator</h5>
                        <p class="small mb-0 opacity-75">Manage Platform</p>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Full platform access</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>User management</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Coach assignments</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>Role approvals</li>
                            <li class="mb-2"><i class="bi bi-check text-success me-2"></i>System settings</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);">
    <div class="container my-5 text-center">
        <h2 class="display-5 fw-bold mb-4" style="color: #000000;">Ready to Get Started?</h2>
        <p class="lead mb-5 mx-auto" style="max-width: 700px; color: #000000; opacity: 0.85;">Join thousands of users already making a difference. Sign up today and start your journey toward a sustainable future.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?php echo SITE_URL; ?>/auth/register.php" class="btn btn-dark btn-lg px-5 py-3 shadow-lg">
                <i class="bi bi-person-plus"></i> Create Free Account
            </a>
            <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-outline-dark btn-lg px-5 py-3">
                <i class="bi bi-envelope"></i> Contact Us
            </a>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
