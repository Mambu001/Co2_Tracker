<?php
require_once '../config/config.php';

// Use appropriate header
if (isLoggedIn()) {
    $pageTitle = 'Terms of Service';
    include '../includes/header.php';
    echo '<main>';
} else {
    include '../includes/public-header.php';
}
?>

    <div class="container py-5" style="padding-top: 100px !important;">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="mb-4">Terms of Service</h1>
                <p class="text-muted mb-4">Last Updated: December 15, 2025</p>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">1. Acceptance of Terms</h4>
                        <p>By accessing and using the CO2 Tracker platform, you accept and agree to be bound by the terms and provisions of this agreement. If you do not agree to these terms, please do not use our service.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">2. User Accounts</h4>
                        <p><strong>Account Creation:</strong></p>
                        <ul>
                            <li>You must provide accurate and complete information during registration</li>
                            <li>You are responsible for maintaining the confidentiality of your account credentials</li>
                            <li>You must be at least 13 years old to create an account</li>
                            <li>One person or entity may not maintain more than one account</li>
                        </ul>
                        <p class="mt-3"><strong>Account Security:</strong></p>
                        <ul>
                            <li>You are responsible for all activities that occur under your account</li>
                            <li>Notify us immediately of any unauthorized use of your account</li>
                            <li>We reserve the right to suspend or terminate accounts that violate these terms</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">3. Use of Service</h4>
                        <p><strong>Permitted Use:</strong></p>
                        <ul>
                            <li>Track your personal carbon footprint activities</li>
                            <li>Access educational content about sustainability</li>
                            <li>Communicate with assigned peer coaches</li>
                            <li>View your analytics and progress reports</li>
                        </ul>
                        <p class="mt-3"><strong>Prohibited Activities:</strong></p>
                        <ul>
                            <li>Submitting false or misleading information</li>
                            <li>Attempting to gain unauthorized access to the system</li>
                            <li>Interfering with other users' use of the service</li>
                            <li>Using the service for any illegal purpose</li>
                            <li>Reverse engineering or attempting to extract source code</li>
                            <li>Transmitting viruses, malware, or harmful code</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">4. User Content and Data</h4>
                        <p><strong>Your Data:</strong></p>
                        <ul>
                            <li>You retain ownership of the activity data you submit</li>
                            <li>You grant us a license to use your data to provide the service</li>
                            <li>We may use aggregated, anonymized data for research and improvement</li>
                        </ul>
                        <p class="mt-3"><strong>Data Accuracy:</strong></p>
                        <ul>
                            <li>Carbon emission calculations are estimates based on standard factors</li>
                            <li>We strive for accuracy but do not guarantee perfect precision</li>
                            <li>You are responsible for the accuracy of data you input</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">5. Coach and Officer Roles</h4>
                        <p><strong>Peer Coaches:</strong></p>
                        <ul>
                            <li>Peer coaches provide guidance and encouragement, not professional advice</li>
                            <li>Coach recommendations are suggestions, not requirements</li>
                            <li>Coaches must respect user privacy and confidentiality</li>
                        </ul>
                        <p class="mt-3"><strong>Environmental Officers:</strong></p>
                        <ul>
                            <li>Officers manage educational content and system settings</li>
                            <li>Officers have access to system-wide analytics</li>
                            <li>Officers must use their privileges responsibly</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">6. Intellectual Property</h4>
                        <p>All content, features, and functionality of the CO2 Tracker platform, including but not limited to text, graphics, logos, and software, are owned by us or our licensors and are protected by copyright, trademark, and other intellectual property laws.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">7. Disclaimers</h4>
                        <p><strong>Service Availability:</strong></p>
                        <ul>
                            <li>The service is provided "as is" and "as available"</li>
                            <li>We do not guarantee uninterrupted or error-free service</li>
                            <li>We may modify or discontinue features without notice</li>
                        </ul>
                        <p class="mt-3"><strong>Educational Content:</strong></p>
                        <ul>
                            <li>Information provided is for educational purposes only</li>
                            <li>We make no warranties about the completeness or accuracy of content</li>
                            <li>Consult professionals for specific environmental advice</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">8. Limitation of Liability</h4>
                        <p>To the fullest extent permitted by law, we shall not be liable for any indirect, incidental, special, consequential, or punitive damages resulting from your use of or inability to use the service.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">9. Termination</h4>
                        <p>We reserve the right to suspend or terminate your account and access to the service at our sole discretion, without notice, for conduct that we believe:</p>
                        <ul>
                            <li>Violates these Terms of Service</li>
                            <li>Harms other users or the service</li>
                            <li>Exposes us to legal liability</li>
                        </ul>
                        <p class="mt-3">You may terminate your account at any time through your profile settings.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3">10. Changes to Terms</h4>
                        <p>We reserve the right to modify these terms at any time. We will notify users of any material changes by posting a notice on the platform or sending an email notification. Continued use of the service after changes constitutes acceptance of the modified terms.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-3">11. Contact Information</h4>
                        <p>For questions about these Terms of Service, please contact us:</p>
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
