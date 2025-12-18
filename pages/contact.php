<?php
require_once '../config/config.php';

$db = new Database();
$conn = $db->getConnection();

$pageTitle = "Contact Us";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        setFlash('danger', 'Please fill in all fields');
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message, user_id) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message, $userId])) {
            setFlash('success', 'Thank you for contacting us! We will respond to your message shortly.');
        } else {
            setFlash('danger', 'Failed to send message. Please try again.');
        }
    }
    // Redirect to prevent form resubmission on refresh
    header('Location: contact.php');
    exit;
}

// Set page title before including header
$pageTitle = "Contact Us";

// Include appropriate header based on login status
if (isLoggedIn()) {
    // For logged-in users, need to build full page
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $pageTitle . ' - ' . SITE_NAME; ?></title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    </head>
    <body>
        <?php include '../includes/header.php'; ?>
        <main>
    <?php
} else {
    // For public users, public-header.php includes full HTML structure
    require_once '../includes/public-header.php';
}
?>

<section class="page-header text-white py-5" style="background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);">
    <div class="container py-5 mt-5">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-3 fw-bold mb-3">Get In Touch</h1>
                <p class="lead fs-4">Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 50%, #6ee7b7 100%);">
    <div class="container my-5">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-7" id="contact-form">
                <div class="card border-0 shadow-xl">
                    <div class="card-body p-5">
                        <h2 class="fw-bold mb-4">Send Us a Message</h2>
                        
                        <?php displayFlash(); ?>
                        
                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg" id="name" name="name" 
                                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control form-control-lg" id="email" name="email" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                                </div>
                                
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg" id="subject" name="subject" required>
                                        <option value="">Choose a subject...</option>
                                        <option value="General Inquiry" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                                        <option value="Technical Support" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'Technical Support') ? 'selected' : ''; ?>>Technical Support</option>
                                        <option value="Become a Peer Coach" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'Become a Peer Coach') ? 'selected' : ''; ?>>Become a Peer Coach</option>
                                        <option value="Become an Environmental Officer" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'Become an Environmental Officer') ? 'selected' : ''; ?>>Become an Environmental Officer</option>
                                        <option value="Partnership Opportunity" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'Partnership Opportunity') ? 'selected' : ''; ?>>Partnership Opportunity</option>
                                        <option value="Feedback" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'Feedback') ? 'selected' : ''; ?>>Feedback</option>
                                        <option value="Other" <?php echo (isset($_POST['subject']) && $_POST['subject'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                                
                                <div class="col-12">
                                    <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea class="form-control form-control-lg" id="message" name="message" rows="6" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                                </div>
                                
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success btn-lg px-5">
                                        <i class="bi bi-send"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-5">
                <div class="mb-4">
                    <h2 class="fw-bold mb-4">Contact Information</h2>
                    <p class="text-muted mb-4">Feel free to reach out to us through any of the following channels. Our team is here to help!</p>
                </div>

                <div class="card border-0 shadow-lg mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start mb-4">
                            <div class="icon-wrapper me-3">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2">Office Address</h5>
                                <p class="text-muted mb-0">
                                    10 Watfa Street<br>
                                    Port Loko City
                                </p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <div class="icon-wrapper me-3">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2">Email</h5>
                                <p class="mb-1">
                                    <a href="mailto:info@co2tracker.com" class="text-success text-decoration-none">info@co2tracker.com</a>
                                </p>
                                <p class="mb-0">
                                    <a href="mailto:support@co2tracker.com" class="text-success text-decoration-none">support@co2tracker.com</a>
                                </p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <div class="icon-wrapper me-3">
                                <i class="bi bi-phone"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2">Phone</h5>
                                <p class="mb-1">
                                    <a href="tel:+233538426353" class="text-success text-decoration-none">+233 538426353</a>
                                </p>
                                <p class="text-muted small mb-0">Mon-Fri, 9:00 AM - 6:00 PM EST</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="icon-wrapper me-3">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2">Business Hours</h5>
                                <p class="text-muted mb-1">Monday - Friday: 9:00 AM - 6:00 PM</p>
                                <p class="text-muted mb-0">Saturday - Sunday: Closed</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-lg bg-gradient-primary text-white">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-3">Follow Us</h5>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="btn btn-light rounded-circle" style="width: 45px; height: 45px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-facebook text-success"></i>
                            </a>
                            <a href="#" class="btn btn-light rounded-circle" style="width: 45px; height: 45px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-twitter text-success"></i>
                            </a>
                            <a href="#" class="btn btn-light rounded-circle" style="width: 45px; height: 45px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-instagram text-success"></i>
                            </a>
                            <a href="#" class="btn btn-light rounded-circle" style="width: 45px; height: 45px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-linkedin text-success"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Become a Coach/Officer Section -->
<section class="py-5" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-xl" style="border-radius: 12px;">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4 text-success text-center">Interested in Becoming a Coach or Environmental Officer?</h3>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p>
                                    <strong class="text-success">Peer Coaches</strong> help guide and support other users in their carbon reduction journey, 
                                    providing encouragement, monitoring progress, and offering helpful lifestyle tips.
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p>
                                    <strong class="text-success">Environmental Officers</strong> are experts who manage educational content, maintain emission factors, 
                                    review system data accuracy, and provide professional environmental guidance to the community.
                                </p>
                            </div>
                        </div>
                        <p class="text-muted text-center mb-4">
                            If you're interested, please select the appropriate subject and tell us about your 
                            background, experience, and why you'd like to join our team!
                        </p>
                        <div class="text-center">
                            <a href="#contact-form" class="btn btn-success btn-lg px-5 py-3">
                                <i class="bi bi-envelope"></i> Send a Message
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);">
    <div class="container my-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Frequently Asked Questions</h2>
            <p class="lead text-muted">Quick answers to common questions</p>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Is CO2 Tracker really free?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Yes! CO2 Tracker is completely free for all users. We believe environmental action should be accessible to everyone, regardless of budget.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                How accurate are the carbon calculations?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Our calculations are based on internationally recognized emission factors and regularly updated scientific data. While no calculation is 100% perfect, we strive for the highest accuracy possible.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Can I become a peer coach?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Absolutely! Users can request to upgrade their role to peer coach through our contact form or directly in their dashboard. We review all applications carefully.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                How is my data protected?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                We take data privacy seriously. All connections are encrypted, passwords are securely hashed, and we never share your personal information without your explicit consent.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (isLoggedIn()): ?>
        </main>
        <?php require_once '../includes/footer.php'; ?>
    </body>
    </html>
<?php else: ?>
    <?php require_once '../includes/footer.php'; ?>
    </main>
    </body>
    </html>
<?php endif; ?>
