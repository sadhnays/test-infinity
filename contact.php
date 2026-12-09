<?php
$pageTitle = 'Contact Us | Moodle & LMS Development | Infinity SoftHub';
$pageDescription = 'Contact Infinity SoftHub Technologies in Faridabad, India to discuss Moodle, IOMAD, LearnDash or a custom learning platform and share your project brief.';
$pageKeywords = 'Contact Infinity SoftHub, Moodle developer contact, LMS development quote, hire Moodle developer';
$activePage = 'contact';
$pageType = 'ContactPage';

require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/smtps.php';

// Initialize variables
$errors = [];
$success = false;

// Generate CSRF token
if (empty($_SESSION['csrf_token'] ?? '')) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    $submittedToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_SPECIAL_CHARS);
    if (empty($submittedToken) || !hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
        $errors[] = 'Invalid CSRF token. Please try again.';
    } else {
        // Honeypot anti-spam check (bots fill this field, real users don't see it)
        $honeypot = filter_input(INPUT_POST, 'email_verify', FILTER_DEFAULT);
        if (!empty($honeypot)) {
            // Silent reject as spam bot
            $errors[] = 'Request could not be processed due to verification failure.';
        } else {
            // Sanitize and validate inputs
            $name = sanitize_input(filter_input(INPUT_POST, 'name', FILTER_DEFAULT) ?? '');
            $email = sanitize_input(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '');
            $phone = sanitize_input(filter_input(INPUT_POST, 'phone', FILTER_DEFAULT) ?? '');
            $subject = sanitize_input(filter_input(INPUT_POST, 'subject', FILTER_DEFAULT) ?? '');
            $message = sanitize_input(filter_input(INPUT_POST, 'message', FILTER_DEFAULT) ?? '');

            // Validation
            if (empty($name)) { $errors[] = 'Name is required.'; }
            if (empty($email)) {
                $errors[] = 'Email is required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format.';
            }
            if (empty($subject)) { $errors[] = 'Subject is required.'; }
            if (empty($message)) { $errors[] = 'Message is required.'; }

            // If no errors, process form (save to DB, then send email)
            if (empty($errors)) {
                // 1. Create table if not exists
                $pdo = null;
                try {
                    $pdo = get_db_connection();
                    $pdo->exec("
                        CREATE TABLE IF NOT EXISTS contact_messages (
                            id INT AUTO_INCREMENT PRIMARY KEY,
                            name VARCHAR(255) NOT NULL,
                            email VARCHAR(255) NOT NULL,
                            phone VARCHAR(50) DEFAULT NULL,
                            subject VARCHAR(255) NOT NULL,
                            message TEXT NOT NULL,
                            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                            status ENUM('new', 'read', 'replied') DEFAULT 'new',
                            INDEX idx_email (email),
                            INDEX idx_created (created_at)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                    ");
                } catch (Exception $e) {
                    error_log("Contact table creation failed: " . $e->getMessage());
                    $pdo = null; // Ensure $pdo is null if connection or table creation fails
                }

                // 2. Save to database
                $db_saved = false;
                if ($pdo !== null) {
                    try {
                        $stmt = $pdo->prepare("
                            INSERT INTO contact_messages (name, email, phone, subject, message)
                            VALUES (?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([$name, $email, $phone, $subject, $message]);
                        $db_saved = true;
                    } catch (Exception $e) {
                        error_log("Saving contact message failed: " . $e->getMessage());
                    }
                }

                // 3. Send email notification via SMTP
                if ($db_saved) {
                    $success = true;
                    try {
                        send_contact_notification($name, $email, $phone, $subject, $message);
                    } catch (Exception $e) {
                        error_log("Contact email sending failed: " . $e->getMessage());
                    }
                } else {
                    // Fallback to direct SMTP if database failed
                    $sent = send_contact_notification($name, $email, $phone, $subject, $message);
                    if ($sent) {
                        $success = true;
                    } else {
                        $errors[] = 'Failed to submit form. Please email us directly at info@infinitysofthub.com';
                    }
                }

                // Regenerate CSRF token after submission
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                // Send successful submissions to the Thank You page (Post/Redirect/Get,
                // also lets analytics track conversions on /thank-you.php)
                if ($success) {
                    $_SESSION['contact_thanks_name'] = $name;
                    header('Location: ' . base_url('thank-you.php'), true, 303);
                    exit;
                }
            }
        }
    }
}
?>
<?php require_once 'includes/header.php'; ?>

    <!-- Page Hero -->
    <section class="page-hero" data-aos="fade-up">
        <div class="container">
            <h1>Contact <span class="gradient-text">Us</span></h1>
            <p>Get in touch with our team for enterprise IT solutions</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section">
        <div class="container" style="display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:start;">
            <!-- Contact Form -->
            <div data-aos="fade-right">
                <h2 class="section-title" style="text-align:left;">Send Us a Message</h2>
                <div class="blue-underline"></div>

                <?php if ($success): ?>
                    <div style="background:#10B981; color:white; padding:1rem; border-radius:var(--radius-sm); margin-bottom:2rem;">
                        <i class="fas fa-check-circle"></i> Thank you! Your message has been sent successfully.
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div style="background:#EF4444; color:white; padding:1rem; border-radius:var(--radius-sm); margin-bottom:2rem;">
                        <ul style="margin:0; padding-left:1.5rem;">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" style="display:flex; flex-direction:column; gap:1.5rem;">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <!-- Honeypot field for anti-spam security (hidden from users) -->
                    <div style="display: none; visibility: hidden; opacity: 0; position: absolute; left: -9999px;">
                        <input type="text" name="email_verify" tabindex="-1" autocomplete="off" value="">
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                        <div>
                            <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Name *</label>
                            <input type="text" name="name" required autocomplete="name" style="width:100%; padding:12px 16px; border:1px solid var(--border); border-radius:var(--radius-sm); font-family:var(--font-family);">
                        </div>
                        <div>
                            <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Email *</label>
                            <input type="email" name="email" required autocomplete="email" style="width:100%; padding:12px 16px; border:1px solid var(--border); border-radius:var(--radius-sm); font-family:var(--font-family);">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                        <div>
                            <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Phone</label>
                            <input type="tel" name="phone" autocomplete="tel" style="width:100%; padding:12px 16px; border:1px solid var(--border); border-radius:var(--radius-sm); font-family:var(--font-family);">
                        </div>
                        <div>
                            <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Subject *</label>
                            <input type="text" name="subject" required style="width:100%; padding:12px 16px; border:1px solid var(--border); border-radius:var(--radius-sm); font-family:var(--font-family);">
                        </div>
                    </div>

                    <div>
                        <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Message *</label>
                        <textarea name="message" rows="5" required style="width:100%; padding:12px 16px; border:1px solid var(--border); border-radius:var(--radius-sm); font-family:var(--font-family); resize:vertical;"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="align-self:flex-start;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div data-aos="fade-left">
                <h2 class="section-title" style="text-align:left;">Get in Touch</h2>
                <div class="blue-underline"></div>

                <div style="display:flex; flex-direction:column; gap:2rem; margin-top:2rem;">
                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:50px; height:50px; background:var(--bg-light); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--accent);">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom:0.5rem;">Our Location</h4>
                             <p style="color:var(--text-gray);">Plot No. 6 & 7, Wazirpur Road, Jeevan Nagar, Sector 87, Neharpar, Faridabad, Haryana - 121014</p>
                        </div>
                    </div>

                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:50px; height:50px; background:var(--bg-light); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--accent);">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom:0.5rem;">Call Us</h4>
                             <p style="color:var(--text-gray);">+91-129-2985010</p>
                        </div>
                    </div>

                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:50px; height:50px; background:var(--bg-light); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--accent);">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom:0.5rem;">Email Us</h4>
                            <p style="color:var(--text-gray);">info@infinitysofthub.com</p>
                        </div>
                    </div>
                </div>

                <!-- Office Hours -->
                <div style="margin-top:3rem; padding:2rem; background:var(--bg-light); border-radius:var(--radius-md);">
                    <h4 style="margin-bottom:1rem;">Office Hours</h4>
                    <p style="color:var(--text-gray); margin-bottom:0.5rem;">Monday - Friday: 9:00 AM - 6:00 PM</p>
                    <p style="color:var(--text-gray);">Saturday - Sunday: Closed</p>
                </div>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
