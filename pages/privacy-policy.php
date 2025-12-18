<?php
require_once '../config/config.php';

// Use appropriate header
if (isLoggedIn()) {
    $pageTitle = 'Privacy Policy';
    include '../includes/header.php';
    echo '<main>';
} else {
    include '../includes/public-header.php';
}
?>

    <div class="container py-5" style="padding-top: 100px !important;">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="mb-4">Privacy Policy</h1>
                <p class="text-muted mb-4">Last Updated: December 15, 2025</p>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">1. Information We Collect</h4>
                        <p>We collect information that you provide directly to us, including:</p>
                        <ul>
                            <li>Name, email address, and contact information</li>
                            <li>Carbon footprint activity data</li>
                            <li>Account preferences and settings</li>
                            <li>Communications with coaches and support staff</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">2. How We Use Your Information</h4>
                        <p>We use the information we collect to:</p>
                        <ul>
                            <li>Provide, maintain, and improve our carbon tracking services</li>
                            <li>Calculate and analyze your carbon footprint</li>
                            <li>Send you educational content and recommendations</li>
                            <li>Facilitate communication with peer coaches</li>
                            <li>Respond to your requests and provide customer support</li>
                            <li>Monitor and analyze usage trends</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">3. Information Sharing</h4>
                        <p>We do not sell your personal information. We may share your information with:</p>
                        <ul>
                            <li><strong>Assigned Coaches:</strong> Your carbon tracking data and activity logs are shared with your assigned peer coach to provide personalized guidance</li>
                            <li><strong>Environmental Officers:</strong> Aggregated, anonymized data may be used for system-wide analytics</li>
                            <li><strong>Legal Requirements:</strong> When required by law or to protect our rights</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">4. Data Security</h4>
                        <p>We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the Internet is 100% secure.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">5. Your Rights</h4>
                        <p>You have the right to:</p>
                        <ul>
                            <li>Access your personal information</li>
                            <li>Correct inaccurate data</li>
                            <li>Request deletion of your account and data</li>
                            <li>Export your activity data</li>
                            <li>Opt-out of non-essential communications</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">6. Cookies and Tracking</h4>
                        <p>We use cookies and similar tracking technologies to maintain your session, remember your preferences, and analyze site usage. You can control cookies through your browser settings.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">7. Children's Privacy</h4>
                        <p>Our service is not directed to individuals under the age of 13. We do not knowingly collect personal information from children under 13.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">8. Changes to This Policy</h4>
                        <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last Updated" date.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-3">9. Contact Us</h4>
                        <p>If you have questions about this Privacy Policy, please contact us:</p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-envelope"></i> Email: <a href="mailto:info@co2tracker.com">info@co2tracker.com</a></li>
                            <li><i class="bi bi-phone"></i> Phone: <a href="tel:+233538426353">+233 538426353</a></li>
                            <li><i class="bi bi-geo-alt"></i> Address: 10 Watfa Street, Port Loko City</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-success">Back to Home</a>
                </div>
            </div>
        </div>
    </div>

<?php if (isLoggedIn()): ?>
</main>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>
